<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Atlet;
use App\Models\Pelatih;
use App\Models\Jadwal;
use App\Models\Tagihan; 
use Carbon\Carbon;
use Illuminate\Support\Facades\DB; // [PENTING] Untuk fungsi grafik

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 🟢 SUNTIKAN BARU: Alat bantu tangkap filter waktu & pelatih dinamis untuk grafik keaktifan
        $periode = $request->input('periode', date('Y-m'));
        $filter_tahun = substr($periode, 0, 4);
        $filter_bulan = substr($periode, 5, 2);
        
        $selected_pelatih = $request->input('pelatih_id');
        $list_pelatih = DB::table('pelatihs')->select('id', 'nama_lengkap')->get();

        // 1. Statistik Utama 
        $totalAtlet = Atlet::where('status', 'Aktif')->count(); 
        $totalPelatih = Pelatih::where('status', 'Aktif')->count();
        // Menghitung jadwal yang belum lewat (hari ini ke depan)
        $jadwalMendatang = Jadwal::whereDate('tanggal', '>=', now())->count();
        
        // ========================================================
        // [TAMBAHAN MISI 4] REKAP ATLET (Sesuai Saran Dosen)
        // ========================================================
        // A. Atlet Kurang Aktif (Status selain Aktif, misal Non-Aktif)
        $atletKurangAktif = Atlet::where('status', '!=', 'Aktif')->count();

        // B. Kalkulasi Otomatis Jumlah Atlet Telat Materi (Optimasi 1 Single Query)
        $atletTelatMateri = Atlet::where('status', 'Aktif')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('jadwals')
                    ->whereColumn('jadwals.kategori', 'atlets.kategori')
                    ->whereRaw('DATE(jadwals.tanggal) < DATE(COALESCE(atlets.tanggal_gabung, atlets.created_at))')
                    ->where('jadwals.status', '!=', 'Dibatalkan');
            })
            ->count();
        // ========================================================

        // 2. Pendapatan Bulan Ini (Hanya yang Lunas)
        $pendapatanBulanIni = 0;
        try {
            $pendapatanBulanIni = Tagihan::where('status', 'Lunas')
                ->whereRaw('YEAR(COALESCE(tanggal_lunas, updated_at)) = ?', [now()->year])
                ->whereRaw('MONTH(COALESCE(tanggal_lunas, updated_at)) = ?', [now()->month])
                ->sum('nominal');
        } catch (\Exception $e) {
            $pendapatanBulanIni = 0;
        }

        // 3. Statistik Gender (Untuk Grafik Lingkaran)
        $cowok = Atlet::where('jenis_kelamin', 'Laki-laki')->count();
        $cewek = Atlet::where('jenis_kelamin', 'Perempuan')->count();
        
        // 4. Statistik Kelompok Umur (Cocokkan KU-10 maupun KU-10 Putra/Putri)
        $ku_stats = [];
        foreach (['KU-10', 'KU-12', 'KU-14', 'KU-16', 'KU-18'] as $ku) {
            $ku_stats[$ku] = Atlet::where(function ($q) use ($ku) {
                $q->where('kategori', $ku)
                  ->orWhere('kategori', 'like', $ku . ' %');
            })->count();
        }

        $kuLabels = array_keys($ku_stats);
        $kuValues = array_values($ku_stats);

        // 5. Data Grafik Pendapatan 6 Bulan Terakhir (6 bulan berurutan)
        $incomeLabels = [];
        $incomeValues = [];
        for ($i = 5; $i >= 0; $i--) {
            $dt = now()->startOfMonth()->subMonths($i);
            $incomeLabels[] = $dt->translatedFormat('M Y');
            try {
                $incomeValues[] = (int) Tagihan::where('status', 'Lunas')
                    ->whereRaw('YEAR(COALESCE(tanggal_lunas, updated_at)) = ?', [$dt->year])
                    ->whereRaw('MONTH(COALESCE(tanggal_lunas, updated_at)) = ?', [$dt->month])
                    ->sum('nominal');
            } catch (\Exception $e) {
                $incomeValues[] = 0;
            }
        }

        // 6. Jadwal Hari Ini & Mendatang (Untuk Tabel Widget)
        $upcomingSchedules = Jadwal::with('pelatih')
                             ->whereDate('tanggal', '>=', Carbon::today())
                             ->orderBy('tanggal', 'asc')
                             ->orderBy('jam_mulai', 'asc')
                             ->take(5)
                             ->get();

        // 7. Data Grafik & Tabel Kontribusi Mengajar Pelatih (Mendukung Freelance Multi-Coach + Legacy)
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

        // Kirim ke View (Termasuk variabel baru)
        return view('admin.dashboard', compact(
            'totalAtlet', 
            'totalPelatih', 
            'jadwalMendatang', 
            'pendapatanBulanIni',
            'cowok', 
            'cewek', 
            'kuLabels', 
            'kuValues',
            'incomeLabels', 
            'incomeValues',
            'upcomingSchedules',
            'atletKurangAktif', 
            'atletTelatMateri',  
            'periode',               // 🟢 SUNTIKAN BARU
            'filter_tahun',          // 🟢 SUNTIKAN BARU
            'filter_bulan',          // 🟢 SUNTIKAN BARU
            'coach_attendance_data', // 🟢 SUNTIKAN BARU
            'coach_breakdown',       // 🟢 SUNTIKAN BARU
            'list_pelatih'           // 🟢 SUNTIKAN BARU
        ));
    }
}