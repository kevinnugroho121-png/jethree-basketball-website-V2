<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB; // WAJIB DITAMBAHKAN untuk fungsi query Kategori

// Import Model yang dibutuhkan
use App\Models\Atlet;
use App\Models\Tagihan;
use App\Models\Pembayaran; 

class DashboardController extends Controller
{
    // WAJIB tambahkan Request $request di sini untuk menangkap aksi Filter
    public function index(Request $request)
    {
        /**
         * ============================================
         * DASHBOARD OWNER (EXECUTIVE MODE)
         * Fokus: Monitoring, Grafik Tren, & Keuangan
         * ============================================
         */

        // ---------------------------------------------------------
        // 0. TANGKAP INPUT FILTER DARI VIEW (Menggunakan Input Month)
        // ---------------------------------------------------------
        // Format input type="month" adalah "YYYY-MM" (contoh: "2026-05")
        $periode = $request->input('periode');
        
        // Jika periode kosong (misal baru pertama buka / tombol reset diklik), pakai bulan ini
        if (!$periode) {
            $periode = date('Y-m');
        }

        // Pecah periode menjadi Tahun dan Bulan untuk digunakan di query bawahnya
        $filter_tahun = substr($periode, 0, 4); // Ambil 4 digit pertama (Tahun)
        $filter_bulan = substr($periode, 5, 2); // Ambil 2 digit terakhir (Bulan)

        // ---------------------------------------------------------
        // 1. KARTU STATISTIK (ANGKA RINGKASAN)
        // ---------------------------------------------------------
        
        // Total Atlet Aktif
        $atlet_aktif = Atlet::where('status', 'Aktif')->count();

        // Total Pemasukan (Diambil dari tabel Tagihan yang Lunas agar akurat)
        $total_pemasukan = Tagihan::where('status', 'Lunas')->sum('nominal');

        // Total Piutang (Uang yang belum masuk)
        $tagihan_belum_lunas = Tagihan::whereIn('status', ['Belum Lunas', 'Menunggu Verifikasi'])
                                      ->sum('nominal');

        // ---------------------------------------------------------
        // 2. DATA UNTUK GRAFIK "TREN PEMASUKAN BULANAN" (Line Chart - 1 Query)
        // ---------------------------------------------------------
        $monthlyTotals = Tagihan::select(
                DB::raw('MONTH(COALESCE(tanggal_lunas, updated_at)) as bln'),
                DB::raw('SUM(nominal) as total')
            )
            ->where('status', 'Lunas')
            ->whereYear(DB::raw('COALESCE(tanggal_lunas, updated_at)'), $filter_tahun)
            ->groupBy('bln')
            ->pluck('total', 'bln');

        $income_data = [];
        $bulan_label = [];
        
        for ($i = 1; $i <= 12; $i++) {
            $bulan_label[] = Carbon::create()->month($i)->translatedFormat('F');
            $income_data[] = (int) ($monthlyTotals[$i] ?? 0);
        }

        // ---------------------------------------------------------
        // 3. RINCIAN TAGIHAN BULANAN (Sesuai Filter) untuk di bawah Line Chart
        // ---------------------------------------------------------
        // Hitung berapa yang SUDAH bayar (Lunas) di bulan & tahun filter
        $sudah_bayar = Tagihan::where('bulan', (int)$filter_bulan)
                              ->where('tahun', (int)$filter_tahun)
                              ->where('status', 'Lunas')
                              ->count();

        // Hitung berapa yang BELUM bayar / menunggu verifikasi di bulan & tahun filter
        $belum_bayar = Tagihan::where('bulan', (int)$filter_bulan)
                              ->where('tahun', (int)$filter_tahun)
                              ->whereIn('status', ['Belum Lunas', 'Menunggu Verifikasi'])
                              ->count();

        $total_tagihan_bulan = $sudah_bayar + $belum_bayar;

        // ---------------------------------------------------------
        // 4. DATA UNTUK GRAFIK "DISTRIBUSI KATEGORI" (Donut Chart)
        // ---------------------------------------------------------
        // Menghitung jumlah atlet aktif berdasarkan kolom 'kategori'
        // Catatan: Jika namakolom di database adalah 'kategori_umur', sesuaikan tulisan 'kategori' di bawah ini
        $kategori_data = Atlet::select('kategori', DB::raw('count(*) as total'))
                              ->where('status', 'Aktif')
                              ->groupBy('kategori')
                              ->get();

        // Dipecah menjadi array agar bisa dibaca oleh Chart.js di View
        $donut_labels = $kategori_data->pluck('kategori')->toArray();
        $donut_data = $kategori_data->pluck('total')->toArray();

        // ---------------------------------------------------------
        // 4b. DATA GRAFIK "TREN KEHADIRAN BULANAN COACH" (Poin 50)
        // ---------------------------------------------------------
        // 🟢 SUNTIKAN BARU: Tangkap filter ID coach & sediakan master list pelatih untuk opsi dropdown web
        $selected_pelatih = $request->input('pelatih_id');
        $list_pelatih = DB::table('pelatihs')->select('id', 'nama_lengkap')->get();

        $coach_attendance_data = [];

        for ($m = 1; $m <= 12; $m++) {
            $query_grafik = DB::table('absensis')
                ->join('jadwals', 'absensis.jadwal_id', '=', 'jadwals.id')
                ->whereYear('absensis.tanggal_latihan', $filter_tahun)
                ->whereMonth('absensis.tanggal_latihan', $m);

            if ($selected_pelatih) {
                $query_grafik->where(function ($q) use ($selected_pelatih) {
                    $q->where('jadwals.pelatih_id', $selected_pelatih)
                      ->orWhereExists(function ($sub) use ($selected_pelatih) {
                          $sub->select(DB::raw(1))
                              ->from('jadwal_pelatih_hadir')
                              ->whereColumn('jadwal_pelatih_hadir.jadwal_id', 'jadwals.id')
                              ->where('jadwal_pelatih_hadir.pelatih_id', $selected_pelatih);
                      });
                });
            }

            $coach_attendance_data[] = $query_grafik->count(DB::raw('DISTINCT absensis.jadwal_id'));
        }

        // Breakdown mendukung multi-coach (jadwal_pelatih_hadir) + legacy
        $pivotRows = DB::table('jadwal_pelatih_hadir')
            ->join('jadwals', 'jadwal_pelatih_hadir.jadwal_id', '=', 'jadwals.id')
            ->join('pelatihs', 'jadwal_pelatih_hadir.pelatih_id', '=', 'pelatihs.id')
            ->whereExists(function ($sub) use ($filter_tahun, $filter_bulan) {
                $sub->select(DB::raw(1))
                    ->from('absensis')
                    ->whereColumn('absensis.jadwal_id', 'jadwals.id')
                    ->whereYear('absensis.tanggal_latihan', $filter_tahun)
                    ->whereMonth('absensis.tanggal_latihan', $filter_bulan);
            })
            ->when($selected_pelatih, fn($q) => $q->where('pelatihs.id', $selected_pelatih))
            ->select('pelatihs.id', 'pelatihs.nama_lengkap', 'jadwals.id as jadwal_id')
            ->get();

        $legacyRows = DB::table('absensis')
            ->join('jadwals', 'absensis.jadwal_id', '=', 'jadwals.id')
            ->join('pelatihs', 'jadwals.pelatih_id', '=', 'pelatihs.id')
            ->whereYear('absensis.tanggal_latihan', $filter_tahun)
            ->whereMonth('absensis.tanggal_latihan', $filter_bulan)
            ->whereNotExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('jadwal_pelatih_hadir')
                    ->whereColumn('jadwal_pelatih_hadir.jadwal_id', 'jadwals.id');
            })
            ->when($selected_pelatih, fn($q) => $q->where('pelatihs.id', $selected_pelatih))
            ->select('pelatihs.id', 'pelatihs.nama_lengkap', 'jadwals.id as jadwal_id')
            ->get();

        $coach_breakdown = $pivotRows->merge($legacyRows)
            ->unique(fn($row) => $row->id . '-' . $row->jadwal_id)
            ->groupBy('id')
            ->map(function ($items) {
                return (object) [
                    'nama_lengkap' => $items->first()->nama_lengkap,
                    'total_mengajar' => $items->count(),
                ];
            })
            ->sortByDesc('total_mengajar')
            ->values();

        // ---------------------------------------------------------
        // 5. RIWAYAT TRANSAKSI TERBARU (Tabel Bawah)
        // ---------------------------------------------------------
        // Ambil dari Tagihan yang sudah lunas, urutkan dari yang terbaru diverifikasi
        $riwayat_terbaru = Tagihan::with(['atlet.user']) // Pastikan relasi atlet dan user dimuat
                            ->where('status', 'Lunas')
                            ->orderBy('updated_at', 'desc')
                            ->take(5)
                            ->get();

        // ---------------------------------------------------------
        // 6. KIRIM SEMUA VARIABEL KE VIEW
        // ---------------------------------------------------------
        return view('owner.dashboard', compact(
            'periode',              // Variabel BARU untuk value input form filter tipe Month
            'filter_bulan',         // Wajib untuk select option form filter (meski sekarang pakai input month)
            'filter_tahun',         // Wajib untuk select option form filter
            'atlet_aktif', 
            'total_pemasukan', 
            'tagihan_belum_lunas',
            'income_data',          // Wajib untuk Grafik Garis
            'bulan_label',          // Wajib untuk Grafik Garis
            'sudah_bayar',          // Rincian kotak sudah bayar
            'belum_bayar',          // Rincian kotak belum bayar
            'total_tagihan_bulan',  // Rincian kotak total tagihan
            'donut_labels',         // Label kategori (KU-10, KU-12, dll)
            'donut_data',           // Angka total per kategori
            'coach_attendance_data', // [BARU] Suplai data grafik tren kehadiran coach (Poin 50)
            'coach_breakdown',
            'list_pelatih',         // 🟢 SUNTIKAN BARU: Daftarkan ini agar dibaca oleh form dropdown blade web
            'riwayat_terbaru'       // Wajib untuk Tabel Riwayat
        ));
    }
}