<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Pelatih;
use App\Models\Jadwal;
use App\Models\Absensi;
use Barryvdh\DomPDF\Facade\Pdf; // Import PDF

class RekapPelatihController extends Controller
{
    // Siapkan array bulan untuk dipakai di semua fungsi
    private $namaBulan = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
        '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
        '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
    ];

    // Fungsi Pembantu untuk menghitung data rekap (Mendukung Logika Takeover Pelatih)
    private function hitungRekap($bulan, $tahun, $pelatih_id = null)
    {
        $pelatihs = $pelatih_id ? Pelatih::where('id', $pelatih_id)->get() : Pelatih::where('status', 'Aktif')->get();
        $rekapData = [];
        $hariIni = Carbon::today();

        foreach ($pelatihs as $pelatih) {
            // A. Jadwal di mana pelatih ini tercatat hadir di tabel multi-coach (jadwal_pelatih_hadir)
            $hadirPivotIds = Jadwal::whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->whereHas('pelatihHadirs', function ($q) use ($pelatih) {
                    $q->where('pelatihs.id', $pelatih->id);
                })
                ->pluck('id')
                ->toArray();

            // B. Jadwal khusus yang ditugaskan ke pelatih ini (fallback kompatibilitas data lama)
            $jadwals = Jadwal::where('pelatih_id', $pelatih->id)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->get();

            $hadirLegacyIds = [];
            $hangus = 0;
            $belumMulai = 0;

            foreach ($jadwals as $jadwal) {
                if (in_array($jadwal->id, $hadirPivotIds)) {
                    continue;
                }
                $absensi = Absensi::where('jadwal_id', $jadwal->id)->first();
                if ($absensi) {
                    if ($jadwal->is_takeover || ($absensi->pelatih_hadir_id && $absensi->pelatih_hadir_id != $pelatih->id)) {
                        $hangus++;
                    } else {
                        $hadirLegacyIds[] = $jadwal->id;
                    }
                } else {
                    Carbon::parse($jadwal->tanggal)->isBefore($hariIni) ? $hangus++ : $belumMulai++;
                }
            }

            // C. Sesi pengganti / takeover lama (fallback jika belum masuk jadwal_pelatih_hadir)
            $takeoverIds = Jadwal::where(function ($q) use ($pelatih) {
                    $q->where('pelatih_id', '!=', $pelatih->id)->orWhereNull('pelatih_id');
                })
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->whereHas('absensis', function ($q) use ($pelatih) {
                    $q->where('pelatih_hadir_id', $pelatih->id);
                })
                ->pluck('id')
                ->toArray();

            $allHadirIds = array_unique(array_merge($hadirPivotIds, $hadirLegacyIds, $takeoverIds));
            $hadir = count($allHadirIds);
            $totalJadwal = $hadir + $hangus + $belumMulai;
            $persentase = $totalJadwal > 0 ? round(($hadir / $totalJadwal) * 100) : 0;

            $rekapData[] = [
                'id'           => $pelatih->id,
                'nama'         => $pelatih->nama_lengkap,
                'total_jadwal' => $totalJadwal,
                'hadir'        => $hadir,
                'hangus'       => $hangus,
                'belum_mulai'  => $belumMulai,
                'persentase'   => $persentase,
            ];
        }
        return $rekapData;
    }

    // 1. TAMPILAN HALAMAN INDEX
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));
        
        $rekapData = $this->hitungRekap($bulan, $tahun);
        $namaBulan = $this->namaBulan;

        return view('admin.rekap_pelatih.index', compact('rekapData', 'bulan', 'tahun', 'namaBulan'));
    }

    // 2. CETAK PDF SEMUA PELATIH
    public function cetakPdfSemua(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));
        
        $rekapData = $this->hitungRekap($bulan, $tahun);
        $namaBln = $this->namaBulan[$bulan];

        $pdf = Pdf::loadView('admin.rekap_pelatih.pdf_semua', compact('rekapData', 'namaBln', 'tahun'));
        
        $filename = 'Rekap_Kehadiran_Semua_Pelatih_'.$namaBln.'_'.$tahun.'.pdf';
        if ($request->boolean('download')) {
            return $pdf->download($filename);
        }

        // STREAM = PREVIEW DI BROWSER
        return $pdf->stream($filename); 
    }

    // 3. CETAK PDF PER PELATIH
    public function cetakPdfPelatih(Request $request, $id)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));
        
        $rekapData = $this->hitungRekap($bulan, $tahun, $id);
        
        if(empty($rekapData)) abort(404);

        $dataPelatih = $rekapData[0]; // Ambil data index pertama
        $namaBln = $this->namaBulan[$bulan];

        $pdf = Pdf::loadView('admin.rekap_pelatih.pdf_pelatih', compact('dataPelatih', 'namaBln', 'tahun'));
        
        $filename = 'Rekap_Kinerja_'.$dataPelatih['nama'].'_'.$namaBln.'_'.$tahun.'.pdf';
        if ($request->boolean('download')) {
            return $pdf->download($filename);
        }

        return $pdf->stream($filename);
    }

    // 4. HALAMAN PREVIEW PDF SEMUA (DI DALAM ADMIN)
    public function previewSemua(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));
        
        // URL asli stream PDF-nya
        $pdfUrl = route('admin.rekap-pelatih.cetak-semua', ['bulan' => $bulan, 'tahun' => $tahun]);
        $title = "Preview Rekap Keseluruhan";

        return view('admin.rekap_pelatih.preview', compact('pdfUrl', 'title', 'bulan', 'tahun'));
    }

    // 5. HALAMAN PREVIEW PDF PER PELATIH (DI DALAM ADMIN)
    public function previewPelatih(Request $request, $id)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));
        
        // URL asli stream PDF-nya
        $pdfUrl = route('admin.rekap-pelatih.cetak-pelatih', ['id' => $id, 'bulan' => $bulan, 'tahun' => $tahun]);
        $title = "Preview Kinerja Pelatih";

        return view('admin.rekap_pelatih.preview', compact('pdfUrl', 'title', 'bulan', 'tahun'));
    }
}