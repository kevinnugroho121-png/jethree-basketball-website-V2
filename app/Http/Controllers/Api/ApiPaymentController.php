<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use App\Models\User;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;

class ApiPaymentController extends Controller
{
    // --- KONFIGURASI AWAL MIDTRANS ---
    public function __construct()
    {
        // Set konfigurasi Midtrans dari config/services.php (Aman dari config:cache)
        Config::$serverKey = config('services.midtrans.server_key');
        // Set ke Development/Sandbox Environment (false = sandbox, true = production)
        Config::$isProduction = (bool) config('services.midtrans.is_production', false);
        // Set sanitasi agar data aman
        Config::$isSanitized = (bool) config('services.midtrans.is_sanitized', true);
        // Set 3DS untuk keamanan kartu kredit (wajib true)
        Config::$is3ds = (bool) config('services.midtrans.is_3ds', true);
    }

    // --- 1. FUNGSI UNTUK MINTA TOKEN (Dipanggil dari HP) ---
    public function getSnapToken(Request $request)
    {
        // Validasi: Pastikan ID Tagihan dikirim
        $request->validate([
            'tagihan_id' => 'required|exists:tagihans,id',
        ]);

        // Ambil data tagihan beserta data atletnya
        $tagihan = Tagihan::with('atlet.user')->find($request->tagihan_id);

        if (!$tagihan) {
            return response()->json(['success' => false, 'message' => 'Tagihan tidak ditemukan'], 404);
        }

        // 🛡️ PERLINDUNGAN IDOR: Pastikan atlet yang login adalah pemilik sah tagihan ini
        $user = $request->user();
        if ($user && $user->role === 'atlet') {
            $atlet = $user->atlet;
            if (!$atlet || $tagihan->atlet_id !== $atlet->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses Ditolak! Anda bukan pemilik tagihan ini.'
                ], 403);
            }
        }

        // Cek: Jangan sampai bayar tagihan yang sudah lunas
        if ($tagihan->status == 'Lunas') {
            return response()->json([
                'success' => false, 
                'message' => 'Tagihan ini sudah lunas!'
            ], 400);
        }

        // Buat Order ID Unik (Format: TGH-IDTAGIHAN-TIMESTAMP)
        // Timestamp (waktu) ditambahkan agar ID selalu unik meski user membatalkan dan mengulang bayar
        $orderIdCustom = 'TGH-' . $tagihan->id . '-' . time();

        // Siapkan keranjang belanja untuk Midtrans
        $params = [
            'transaction_details' => [
                'order_id' => $orderIdCustom,
                'gross_amount' => (int) $tagihan->nominal, // Midtrans minta harga dalam Integer (tanpa koma)
            ],
            'customer_details' => [
                'first_name' => $tagihan->atlet->nama_lengkap ?? 'Atlet',
                'email' => $tagihan->atlet->user->email ?? 'noreply@jethree.com', // Email untuk kirim bukti bayar otomatis
            ],
            'item_details' => [
                [
                    'id' => $tagihan->id,
                    'price' => (int) $tagihan->nominal,
                    'quantity' => 1,
                    'name' => 'SPP ' . $tagihan->bulan . ' ' . $tagihan->tahun,
                ]
            ]
        ];

        try {
            // REVISI POIN 2: Gunakan createTransaction agar Token & Redirect URL di-generate otomatis secara dinamis oleh SDK Midtrans
            $transaction = Snap::createTransaction($params);

            // Kirim token dan redirect_url bawaan SDK asli balik ke Aplikasi HP
            return response()->json([
                'success' => true,
                'snap_token' => $transaction->token,
                'redirect_url' => $transaction->redirect_url,
                'order_id_midtrans' => $orderIdCustom 
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // --- 2. FUNGSI CALLBACK (Diketuk oleh Midtrans secara otomatis) ---
    public function midtransCallback(Request $request)
    {
        $serverKey = config('services.midtrans.server_key');
        
        // Buat signature key lokal untuk dicocokkan dengan data Midtrans (Keamanan)
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        // Jika kunci cocok, berarti data valid dari Midtrans
        if ($hashed == $request->signature_key) {
            
            // Ambil ID Tagihan Asli dari Order ID (pecah string 'TGH-123-9999')
            $orderIdParts = explode('-', $request->order_id);
            $tagihanId = $orderIdParts[1] ?? null;

            $tagihan = Tagihan::find($tagihanId);
            if (!$tagihan) return response()->json(['message' => 'Tagihan not found'], 404);

            // Cek Status Transaksi
            if ($request->transaction_status == 'capture' || $request->transaction_status == 'settlement') {
                
                // 🛡️ IDEMPOTENCY CHECK: Cegah duplikasi pencatatan jika Midtrans mengirim callback berulang (retry)
                $paymentProof = 'MIDTRANS-' . $request->transaction_id;
                $alreadyPaid = Pembayaran::where('bukti_pembayaran', $paymentProof)->exists();

                if ($alreadyPaid || $tagihan->status === 'Lunas') {
                    return response()->json(['message' => 'Payment already processed previously'], 200);
                }

                // LUNAS: Update database beserta tanggal lunasnya secara permanen
                $tagihan->update([
                    'status' => 'Lunas',
                    'tanggal_lunas' => now()
                ]);

                // Otomatis membuat riwayat di tabel pembayarans
                Pembayaran::create([
                    'tagihan_id'         => $tagihan->id,
                    'atlet_id'           => $tagihan->atlet_id,
                    'metode'             => 'Midtrans (' . ($request->payment_type ?? 'Otomatis') . ')',
                    'bukti_pembayaran'   => $paymentProof, 
                    'tanggal_pembayaran' => now(), 
                    'jumlah_dibayar'     => $tagihan->nominal,
                ]);

                // Buka gembok atlet jika masih pending
                $tagihan->load('atlet');
                $atlet = $tagihan->atlet;

                if ($atlet) {
                    if ($atlet->status === 'Pending') {
                        $atlet->update(['status' => 'Aktif']);
                    }

                    // 1. Kirim ke Lonceng Semua Akun Admin (Info Uang Masuk)
                    $admins = User::where('role', 'admin')->get();
                    foreach ($admins as $admin) {
                        Notifikasi::create([
                            'user_id'     => $admin->id,
                            'sender_id'   => $atlet->user_id,
                            'target_role' => 'admin',
                            'judul'       => '💰 Pembayaran Midtrans Sukses!',
                            'pesan'       => 'Atlet ' . $atlet->nama_lengkap . ' telah berhasil membayar ' . $tagihan->jenis_tagihan . ' dengan Midtrans LUNAS.',
                            'kategori'    => 'tagihan',
                            'is_read'     => false,
                        ]);
                    }

                    // 2. Kirim ke HP Atlet Sendiri (Info Konfirmasi Sukses di Aplikasi Mobile)
                    if ($atlet->user_id) {
                        Notifikasi::create([
                            'user_id'     => $atlet->user_id,
                            'sender_id'   => null,
                            'target_role' => 'atlet',
                            'judul'       => '✅ Pembayaran Berhasil!',
                            'pesan'       => 'Terima kasih, pembayaran ' . $tagihan->jenis_tagihan . ' Anda sebesar Rp ' . number_format($tagihan->nominal) . ' telah lunas diverifikasi.',
                            'kategori'    => 'tagihan',
                            'is_read'     => false,
                        ]);
                    }
                }
                
            } elseif ($request->transaction_status == 'expire' || $request->transaction_status == 'cancel' || $request->transaction_status == 'deny') {
                // GAGAL: Update database aman (status 'Gagal' sudah terdaftar di enum DB)
                if ($tagihan->status !== 'Lunas') {
                    $tagihan->update(['status' => 'Gagal']);
                }
            }

            return response()->json(['message' => 'Callback received successfully']);
        }

        return response()->json(['message' => 'Invalid Signature'], 403);
    }
}
