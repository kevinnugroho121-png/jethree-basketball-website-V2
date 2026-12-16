<?php

namespace App\Http\Controllers\Atlet;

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

class PembayaranController extends Controller
{
    private function allowedAtletIds(Request $request): array
    {
        return $request->attributes->get('portal_atlets', collect())->pluck('id')->map(fn ($id) => (int) $id)->all();
    }

    private function selectedBills(Request $request): \Illuminate\Support\Collection
    {
        $request->validate(['tagihan_ids' => ['required', 'array', 'min:1', 'max:24'], 'tagihan_ids.*' => ['required', 'integer', 'distinct']]);
        $ids = array_map('intval', $request->input('tagihan_ids'));
        $bills = Tagihan::with('atlet')->whereIn('id', $ids)->whereIn('atlet_id', $this->allowedAtletIds($request))->get();
        if ($bills->count() !== count($ids)) abort(403, 'Sebagian tagihan bukan milik akun wali ini.');
        if ($bills->contains(fn ($bill) => $bill->status !== 'Belum Lunas')) {
            throw \Illuminate\Validation\ValidationException::withMessages(['tagihan_ids' => 'Hanya tagihan yang belum lunas yang dapat dibayar.']);
        }
        return $bills;
    }

    public function create(Request $request, $id_tagihan)
    {
        $bill = Tagihan::with('atlet')->findOrFail($id_tagihan);
        abort_unless(in_array((int) $bill->atlet_id, $this->allowedAtletIds($request), true), 403, 'Anda tidak memiliki akses ke tagihan ini.');
        if ($bill->status !== 'Belum Lunas') return redirect()->route('atlet.tagihan.index')->with('error', 'Tagihan ini sudah lunas atau sedang diproses.');
        return view('atlet.pembayaran.create', ['selected_tagihan' => collect([$bill]), 'total_bayar' => $bill->nominal]);
    }

    public function bulkCreate(Request $request)
    {
        $bills = $this->selectedBills($request);
        return view('atlet.pembayaran.create', ['selected_tagihan' => $bills, 'total_bayar' => $bills->sum('nominal')]);
    }

    public function store(Request $request)
    {
        $request->validate(['tagihan_ids' => ['required', 'array', 'min:1', 'max:24'], 'tagihan_ids.*' => ['required', 'integer', 'distinct'], 'bukti_pembayaran' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:10240']]);
        $bills = $this->selectedBills($request);
        $path = $this->storeCompressedImage($request->file('bukti_pembayaran'), 'bukti_bayar', 200, 1200);

        DB::transaction(function () use ($bills, $path) {
            foreach ($bills as $bill) {
                $locked = Tagihan::lockForUpdate()->findOrFail($bill->id);
                if ($locked->status !== 'Belum Lunas') throw new \RuntimeException('Tagihan berubah status. Muat ulang halaman.');
                Pembayaran::create(['tagihan_id' => $locked->id, 'atlet_id' => $locked->atlet_id, 'metode' => 'Manual Transfer', 'bukti_pembayaran' => $path, 'tanggal_pembayaran' => now(), 'jumlah_dibayar' => $locked->nominal]);
                $locked->update(['status' => 'Menunggu Verifikasi', 'metode_pembayaran' => 'Manual Transfer', 'bukti_pembayaran' => $path]);
            }
        });

        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notifikasi::create(['user_id' => $admin->id, 'sender_id' => $request->user()->id, 'target_role' => 'admin', 'judul' => 'Pembayaran menunggu verifikasi', 'pesan' => $request->user()->name.' mengirim bukti untuk '.$bills->count().' tagihan.', 'kategori' => 'pembayaran', 'is_read' => false]);
        }
        return redirect()->route('atlet.tagihan.index')->with('success', 'Bukti pembayaran terkirim dan menunggu verifikasi admin.');
    }

    public function midtrans(Request $request)
    {
        $bills = $this->selectedBills($request);
        $serverKey = config('services.midtrans.server_key');
        if (!$serverKey) return back()->with('error', 'Pembayaran otomatis belum dikonfigurasi. Silakan gunakan pembayaran manual.');

        Config::$serverKey = $serverKey;
        Config::$isProduction = (bool) config('services.midtrans.is_production', false);
        Config::$isSanitized = (bool) config('services.midtrans.is_sanitized', true);
        Config::$is3ds = (bool) config('services.midtrans.is_3ds', true);
        $amount = (int) $bills->sum('nominal');
        $orderId = 'JT-'.now()->format('ymdHis').'-'.Str::upper(Str::random(8));
        $order = PaymentOrder::create(['user_id' => $request->user()->id, 'order_id' => $orderId, 'method' => 'Midtrans', 'status' => 'pending', 'gross_amount' => $amount]);
        foreach ($bills as $bill) $order->items()->create(['tagihan_id' => $bill->id, 'amount' => (int) $bill->nominal]);

        try {
            $transaction = Snap::createTransaction(['transaction_details' => ['order_id' => $orderId, 'gross_amount' => $amount], 'customer_details' => ['first_name' => $request->user()->name, 'email' => $request->user()->email ?: 'noreply@jethreeacademy.com', 'phone' => $request->user()->phone], 'item_details' => $bills->map(fn ($bill) => ['id' => (string) $bill->id, 'price' => (int) $bill->nominal, 'quantity' => 1, 'name' => Str::limit(($bill->atlet->nama_lengkap ?? 'Atlet').' - '.$bill->judul_tagihan, 50, '')])->all()]);
            $order->update(['snap_token' => $transaction->token, 'redirect_url' => $transaction->redirect_url]);
            return redirect()->away($transaction->redirect_url);
        } catch (\Throwable $exception) {
            $order->update(['status' => 'failed']);
            report($exception);
            return back()->with('error', 'Pembayaran otomatis gagal dibuat. Coba lagi atau gunakan pembayaran manual.');
        }
    }

}
