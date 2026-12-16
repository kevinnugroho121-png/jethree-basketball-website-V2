<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Atlet;
use App\Models\Pelatih;
use App\Models\ProgresAtlet;
use App\Models\Absensi; // [PENTING] Tambahkan Model Absensi untuk hitung nilai

class ProgresAtletController extends Controller
{
    // 1. HALAMAN DAFTAR ATLET (INDEX - MENDUKUNG SISTEM FREELANCE MULTI-COACH)
    public function index(Request $request)
    {
        $query = Atlet::where('status', 'Aktif');

        // Filter Pencarian (Search)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nama_panggilan', 'like', "%{$search}%");
            });
        }

        // Filter Kategori (cocokkan KU-10 maupun KU-10 Putra / KU-10 Putri)
        if ($request->filled('kategori')) {
            $kat = trim((string) $request->kategori);
            $query->where(function ($q) use ($kat) {
                $q->where('kategori', $kat)
                  ->orWhere('kategori', 'like', $kat . ' %');
            });
        }

        $atlets = $query->orderBy('nama_lengkap', 'asc')
                        ->paginate($this->adaptivePerPage($request))
                        ->withQueryString();

        return view('pelatih.progres.index', compact('atlets'));
    }

    // 2. HALAMAN FORMULIR INPUT (SEKARANG JADI AUTO-FILL)
    public function create(Request $request, $id)
    {
        // A. Data Dasar
        $atlet = Atlet::findOrFail($id);
        $user = Auth::user();
        $pelatih = Pelatih::where('user_id', $user->id)->first();

        if (!$pelatih) {
            return redirect()->back()->with('error', 'Profil Pelatih belum lengkap.');
        }

        // B. LOGIKA OTOMATIS (AUTO-CALCULATE DARI ABSENSI BULAN DIPILIH / BERJALAN)
        $bulan = (int) $request->input('bulan', date('n'));
        $tahun = (int) $request->input('tahun', date('Y'));
        $absensis = Absensi::where('atlet_id', $atlet->id)
                           ->where('status', 'H') // Hanya yang hadir
                           ->whereMonth('tanggal_latihan', $bulan)
                           ->whereYear('tanggal_latihan', $tahun)
                           ->get();

        // Nilai Default (Jika belum ada latihan)
        $nilai = [
            'teknik' => 0, // Dribble & Shoot
            'fisik'  => 0, // Passing (Sementara kita mapping ke fisik atau ambil rata2)
            'mental' => 0, // Disiplin/Attitude (Jika ada kolomnya)
            'taktik' => 0, // IQ
            'total_sesi' => $absensis->count()
        ];

        if ($absensis->count() > 0) {
            // RUMUS MAPPING (Sesuaikan dengan kolom di tabel Absensi vs Tabel Rapor)
            // Di tabel Absensi kita punya: nilai_dribble, nilai_pass, nilai_shoot, nilai_iq
            
            // 1. Teknik = Rata-rata (Dribble + Shoot)
            $avgDribble = $absensis->avg('nilai_dribble') ?? 0;
            $avgShoot   = $absensis->avg('nilai_shoot') ?? 0;
            $nilai['teknik'] = round(($avgDribble + $avgShoot) / 2);

            // 2. Fisik = Kita ambil dari Passing (Sementara, atau bisa tambah kolom fisik di absen nanti)
            // Asumsi: Passing butuh fisik/power
            $nilai['fisik'] = round($absensis->avg('nilai_pass') ?? 0);

            // 3. Taktik = Game IQ
            $nilai['taktik'] = round($absensis->avg('nilai_iq') ?? 0);

            // 4. Mental = Kita set default tinggi jika rajin hadir (Bonus Kerajinan)
            // Atau ambil dari rata-rata nilai keseluruhan sebagai baseline
            $nilai['mental'] = round(($nilai['teknik'] + $nilai['taktik']) / 2); 
        }

        // Kirim data perhitungan ($nilai) ke View
        return view('pelatih.progres.create', compact('atlet', 'pelatih', 'nilai'));
    }

    // 3. SIMPAN DATA (SNAPSHOT)
    // Pelatih tetap perlu klik "Simpan" agar data tersimpan permanen sebagai Rapor Bulan Ini
    public function store(Request $request)
    {
        $request->validate([
            'atlet_id'   => 'required',
            'pelatih_id' => 'required',
            'tanggal'    => 'required|date',
            'teknik'     => 'required|numeric|min:0|max:100',
            'fisik'      => 'required|numeric|min:0|max:100',
            'mental'     => 'required|numeric|min:0|max:100',
            'taktik'     => 'required|numeric|min:0|max:100',
        ]);

        $tgl = \Carbon\Carbon::parse($request->tanggal);
        $existing = ProgresAtlet::where('atlet_id', $request->atlet_id)
            ->whereYear('tanggal', $tgl->year)
            ->whereMonth('tanggal', $tgl->month)
            ->first();

        $payload = [
            'pelatih_id' => $request->pelatih_id,
            'atlet_id'   => $request->atlet_id,
            'tanggal'    => $request->tanggal,
            'teknik'     => $request->teknik,
            'fisik'      => $request->fisik,
            'mental'     => $request->mental,
            'taktik'     => $request->taktik,
            'catatan'    => $request->catatan,
        ];

        if ($existing) {
            $existing->update($payload);
        } else {
            ProgresAtlet::create($payload);
        }

        return redirect()->route('pelatih.progres.index')
                         ->with('success', 'Rapor nilai berhasil disimpan! Data diambil dari rata-rata latihan.');
    }
}