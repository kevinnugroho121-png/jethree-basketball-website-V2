<?php

namespace App\Http\Controllers\Atlet;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

// Import Model
use App\Models\Tagihan;
use App\Models\Pembayaran; 

class PembayaranController extends Controller
{
    /**
     * Ambil profil atlet milik user yang login atau gagalkan dengan 403.
     */
    private function currentAtlet()
    {
        $atlet = Auth::user()?->atlet;
        if (!$atlet) {
            abort(403, 'Profil atlet tidak ditemukan.');
        }

        return $atlet;
    }

    /**
     * 1. FORM BAYAR SATUAN (Dari tombol kecil 'Bayar' di tabel riwayat/list)
     */
    public function create($id_tagihan)
    {
        $atlet = $this->currentAtlet();
        $tagihan = Tagihan::findOrFail($id_tagihan);

        if ($tagihan->atlet_id !== $atlet->id) {
            abort(403, 'Anda tidak memiliki akses ke tagihan ini.');
        }

        if ($tagihan->status !== 'Belum Lunas') {
            return redirect()->route('atlet.tagihan.index')
                ->with('error', 'Tagihan ini sudah dibayar atau sedang menunggu verifikasi.');
        }
        
        // Kita bungkus jadi 'collection' agar formatnya sama dengan fitur bulk
        $selected_tagihan = collect([$tagihan]); 
        $total_bayar = $tagihan->nominal;

        return view('atlet.pembayaran.create', compact('selected_tagihan', 'total_bayar'));
    }

    /**
     * 2. FORM BAYAR MERAPEL (Dari tombol 'Bayar Sekarang' hasil checkbox)
     * [INI FITUR BARU YANG KITA BUAT TADI]
     */
    public function bulkCreate(Request $request)
    {
        $atlet = $this->currentAtlet();

        // Validasi: Harus ada tagihan yang dipilih dari checkbox
        if (!$request->has('tagihan_ids') || !is_array($request->tagihan_ids)) {
            return redirect()->back()->with('error', 'Pilih minimal satu tagihan untuk dibayar.');
        }

        // Ambil hanya tagihan milik atlet yang login & belum lunas
        $selected_tagihan = Tagihan::where('atlet_id', $atlet->id)
            ->where('status', 'Belum Lunas')
            ->whereIn('id', $request->tagihan_ids)
            ->get();

        if ($selected_tagihan->isEmpty()) {
            return redirect()->route('atlet.tagihan.index')
                ->with('error', 'Tidak ada tagihan valid yang dapat dibayar.');
        }
        
        // Hitung total otomatis
        $total_bayar = $selected_tagihan->sum('nominal');

        // Kirim ke view yang sama
        return view('atlet.pembayaran.create', compact('selected_tagihan', 'total_bayar'));
    }

    /**
     * 3. PROSES SIMPAN (Menangani Single maupun Bulk)
     */
    public function store(Request $request)
    {
        $atlet = $this->currentAtlet();

        // 1. Validasi
        $request->validate([
            'tagihan_ids'      => 'required|array|min:1', // Wajib Array (kumpulan ID)
            'tagihan_ids.*'    => 'exists:tagihans,id',
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Maks 2MB
        ]);

        // Pastikan seluruh tagihan yang dikirim milik atlet yang login
        $tagihans = Tagihan::whereIn('id', $request->tagihan_ids)->get();
        if ($tagihans->count() !== count(array_unique($request->tagihan_ids))) {
            abort(404, 'Tagihan tidak ditemukan.');
        }

        foreach ($tagihans as $tagihan) {
            if ($tagihan->atlet_id !== $atlet->id) {
                abort(403, 'Akses Ditolak! Anda bukan pemilik tagihan ini.');
            }
            if ($tagihan->status !== 'Belum Lunas') {
                return redirect()->route('atlet.tagihan.index')
                    ->with('error', 'Sebagian tagihan sudah lunas atau sedang menunggu verifikasi.');
            }
        }

        // 2. Upload Gambar (Cukup sekali upload untuk semua tagihan yang dipilih)
        $path = $request->file('bukti_pembayaran')->store('bukti_bayar', 'public');

        // 3. Simpan Pembayaran & update Tagihan dalam transaksi database
        DB::transaction(function () use ($tagihans, $atlet, $path) {
            foreach ($tagihans as $tagihan) {
                Pembayaran::create([
                    'tagihan_id'         => $tagihan->id,
                    'atlet_id'           => $atlet->id,
                    'metode'             => 'Manual Transfer',
                    'bukti_pembayaran'   => $path,
                    'tanggal_pembayaran' => now(),
                    'jumlah_dibayar'     => $tagihan->nominal,
                    'status'             => 'Menunggu Verifikasi'
                ]);

                $tagihan->update([
                    'status'           => 'Menunggu Verifikasi',
                    'bukti_pembayaran' => $path
                ]);
            }
        });

        // ==========================================
        // [FITUR BARU] TEMBAK NOTIFIKASI KE ADMIN
        // ==========================================
        $admin = \App\Models\User::where('role', 'admin')->first(); // Cari superadmin
        
        if ($admin) {
            $namaAtlet = Auth::user()->name;
            $jumlahBulan = $tagihans->count();
            
            \App\Models\Notifikasi::create([
                'user_id'     => $admin->id,
                'sender_id'   => Auth::id(),          // 💡 TAMBAHAN: Catat ID user atlet yang transfer sebagai pengirim
                'target_role' => 'admin',             // 💡 TAMBAHAN: Kunci target role secara spesifik ke admin
                'judul'       => 'Ada Pembayaran Baru! 💰',
                'pesan'       => "Atlet {$namaAtlet} telah membayar {$jumlahBulan} bulan Tagihan/SPP. Segera cek menu Keuangan untuk Verifikasi Lunas.",
                'kategori'    => 'pembayaran',
                'is_read'     => false,
            ]);
        }
        // ==========================================

        // 4. Kembali ke Halaman Tagihan
        return redirect()->route('atlet.tagihan.index')
                         ->with('success', 'Pembayaran berhasil dikirim! Admin akan memverifikasi data Anda.');
    }
}