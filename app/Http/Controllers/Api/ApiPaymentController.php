<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\PaymentOrder;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class ApiPaymentController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production', false);
        Config::$isSanitized = (bool) config('services.midtrans.is_sanitized', true);
        Config::$is3ds = (bool) config('services.midtrans.is_3ds', true);
    }

    public function getSnapToken(Request $request)
    {
        $request->validate([
            'tagihan_id' => ['nullable', 'integer'],
            'tagihan_ids' => ['required_without:tagihan_id', 'array', 'min:1', 'max:24'],
            'tagihan_ids.*' => ['integer', 'distinct'],
            'qris_only' => ['sometimes', 'boolean'],
        ]);

        $user = $request->user();
        $ids = array_values(array_unique(array_map('intval', $request->input('tagihan_ids', [$request->input('tagihan_id')]))));
        $tagihans = Tagihan::with('atlet.user')->whereIn('id', $ids)->get();
        if ($tagihans->count() !== count($ids)) {
            return response()->json(['success' => false, 'message' => 'Sebagian tagihan tidak ditemukan.'], 404);
        }

        $allowedAtletIds = $user->role === 'atlet'
            ? $user->athletes()->pluck('atlets.id')->merge($user->atlet ? [$user->atlet->id] : [])->unique()
            : collect();
        foreach ($tagihans as $tagihan) {
            if ($user->role === 'atlet' && !$allowedAtletIds->contains($tagihan->atlet_id)) {
                return response()->json(['success' => false, 'message' => 'Akses Ditolak! Anda bukan pemilik tagihan ini.'], 403);
            }
            if ($tagihan->status !== 'Belum Lunas') {
                return response()->json(['success' => false, 'message' => 'Pilih hanya tagihan yang belum lunas.'], 422);
            }
        }

        $grossAmount = (int) $tagihans->sum('nominal');
        $orderId = 'JT-' . now()->format('ymdHis') . '-' . Str::upper(Str::random(10));
        $order = PaymentOrder::create([
            'user_id' => $user->id,
            'order_id' => $orderId,
            'method' => $request->boolean('qris_only') ? 'QRIS' : 'Midtrans',
            'status' => 'pending',
            'gross_amount' => $grossAmount,
        ]);
        foreach ($tagihans as $tagihan) {
            $order->items()->create(['tagihan_id' => $tagihan->id, 'amount' => (int) $tagihan->nominal]);
        }

        $params = [
            'transaction_details' => ['order_id' => $orderId, 'gross_amount' => $grossAmount],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email ?? 'noreply@jethreeacademy.com',
                'phone' => $user->phone,
            ],
            'item_details' => $tagihans->map(fn ($tagihan) => [
                'id' => (string) $tagihan->id,
                'price' => (int) $tagihan->nominal,
                'quantity' => 1,
                'name' => Str::limit(($tagihan->atlet->nama_lengkap ?? 'Atlet') . ' - SPP ' . $tagihan->bulan . '/' . $tagihan->tahun, 50, ''),
            ])->all(),
        ];
        if ($request->boolean('qris_only')) $params['enabled_payments'] = ['qris'];

        try {
            $transaction = Snap::createTransaction($params);
            $redirectUrl = $transaction->redirect_url;
            $order->update(['snap_token' => $transaction->token, 'redirect_url' => $redirectUrl]);

            return response()->json([
                'success' => true,
                'snap_token' => $transaction->token,
                'redirect_url' => $redirectUrl,
                'order_id_midtrans' => $orderId,
                'gross_amount' => $grossAmount,
            ]);
        } catch (\Throwable $exception) {
            $order->update(['status' => 'failed']);
            report($exception);
            return response()->json(['success' => false, 'message' => 'Pembayaran belum dapat dibuat. Coba lagi beberapa saat.'], 502);
        }
    }

    public function midtransCallback(Request $request)
    {
        $serverKey = (string) config('services.midtrans.server_key');
        $expected = hash('sha512', $request->order_id . $request->status_code . $request->gross_amount . $serverKey);
        if (!$serverKey || !hash_equals($expected, (string) $request->signature_key)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $order = PaymentOrder::with('items.tagihan.atlet')->where('order_id', $request->order_id)->first();
        if (!$order) return response()->json(['message' => 'Order not found'], 404);
        if ((int) round((float) $request->gross_amount) !== (int) $order->gross_amount) {
            return response()->json(['message' => 'Amount mismatch'], 403);
        }

        if (in_array($request->transaction_status, ['capture', 'settlement'], true)) {
            DB::transaction(function () use ($order, $request) {
                $order = PaymentOrder::with('items.tagihan.atlet')->lockForUpdate()->findOrFail($order->id);
                if ($order->status === 'paid') return;

                foreach ($order->items as $item) {
                    $tagihan = $item->tagihan;
                    if ($tagihan->status !== 'Lunas') {
                        $tagihan->update(['status' => 'Lunas', 'tanggal_lunas' => now(), 'metode_pembayaran' => 'Midtrans (' . ($request->payment_type ?? 'Otomatis') . ')']);
                        Pembayaran::create([
                            'tagihan_id' => $tagihan->id,
                            'atlet_id' => $tagihan->atlet_id,
                            'metode' => 'Midtrans (' . ($request->payment_type ?? 'Otomatis') . ')',
                            'bukti_pembayaran' => 'MIDTRANS-' . $request->transaction_id . '-' . $tagihan->id,
                            'tanggal_pembayaran' => now(),
                            'jumlah_dibayar' => $item->amount,
                        ]);
                    }
                    if ($tagihan->atlet?->status === 'Pending') $tagihan->atlet->update(['status' => 'Aktif']);
                }

                $order->update([
                    'status' => 'paid',
                    'provider_transaction_id' => $request->transaction_id,
                    'paid_at' => now(),
                ]);
                Notifikasi::create([
                    'user_id' => $order->user_id,
                    'target_role' => 'atlet',
                    'judul' => 'Pembayaran berhasil',
                    'pesan' => 'Pembayaran SPP Anda telah dikonfirmasi.',
                    'kategori' => 'tagihan',
                    'is_read' => false,
                ]);
            });
        } elseif (in_array($request->transaction_status, ['expire', 'cancel', 'deny'], true)) {
            if ($order->status !== 'paid') $order->update(['status' => 'failed']);
        }

        return response()->json(['message' => 'Callback received']);
    }
}
