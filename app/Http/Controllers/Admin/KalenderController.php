<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class KalenderController extends Controller
{
    public function index()
    {
        return view('admin.kalender.index');
    }

    public function getEvents(Request $request)
    {
        $user = $request->user();
        $query = Jadwal::with(['pelatih' => fn ($q) => $q->withTrashed()]);

        if ($request->filled('start')) {
            $query->whereDate('tanggal', '>=', substr((string) $request->start, 0, 10));
        }
        if ($request->filled('end')) {
            $query->whereDate('tanggal', '<=', substr((string) $request->end, 0, 10));
        }

        if ($user && $user->role === 'atlet') {
            $activeAtlet = $request->attributes->get('active_atlet');
            if ($activeAtlet) {
                $baseKu = explode(' ', trim((string) $activeAtlet->kategori))[0];
                $query->where(function ($q) use ($activeAtlet, $baseKu) {
                    $q->where('kategori', $activeAtlet->kategori)
                      ->orWhere('kategori', $baseKu);
                });
                if ($activeAtlet->jenis_kelamin === 'Laki-laki') {
                    $query->whereIn('gender', ['Putra', 'Campuran', 'Mix']);
                } elseif ($activeAtlet->jenis_kelamin === 'Perempuan') {
                    $query->whereIn('gender', ['Putri', 'Campuran', 'Mix']);
                }
            }
        } elseif ($user && $user->role === 'pelatih' && $user->pelatih) {
            $pelatihId = $user->pelatih->id;
            $query->where(function ($q) use ($pelatihId) {
                $q->where('pelatih_id', $pelatihId)
                  ->orWhereNull('pelatih_id')
                  ->orWhereHas('pelatihHadirs', fn ($sub) => $sub->where('pelatihs.id', $pelatihId));
            });
        }

        $jadwals = $query->get();
        $events = [];
        $datesWithBackground = [];
        $isAdmin = $user && $user->role === 'admin';

        foreach ($jadwals as $jadwal) {
            // Memastikan jam hanya ambil 5 karakter (HH:mm)
            $jamMulai   = substr($jadwal->jam_mulai, 0, 5);
            $jamSelesai = substr($jadwal->jam_selesai, 0, 5);

            $startIso = $jadwal->tanggal->format('Y-m-d') . 'T' . $jamMulai;
            $endIso   = $jadwal->tanggal->format('Y-m-d') . 'T' . $jamSelesai;
            $dateOnly = $jadwal->tanggal->format('Y-m-d');

            // --- 1. LOGIKA BACKGROUND BIRU ---
            if (!in_array($dateOnly, $datesWithBackground) && strcasecmp($jadwal->status, 'Dibatalkan') != 0) {
                $events[] = [
                    'start'           => $dateOnly,
                    'display'         => 'background',
                    'backgroundColor' => '#dbeafe',
                    'allDay'          => true
                ];
                $datesWithBackground[] = $dateOnly;
            }

            // --- 2. LOGIKA WARNA EVENT ---
            $color = '#166534'; // Hijau Default
            if (strcasecmp($jadwal->status, 'Dibatalkan') == 0) {
                $color = '#ef4444'; // Merah
            }

            // --- 3. MENYUSUN DATA EVENT ---
            $events[] = [
                'id'    => $jadwal->id,
                'title' => 'Latihan: ' . $jadwal->kategori . ($jadwal->gender ? ' ' . $jadwal->gender : ''),
                'start' => $startIso,
                'end'   => $endIso,
                'backgroundColor' => $color,
                    'borderColor'     => $color,
                'textColor'       => '#ffffff',
                'allDay'          => false,
                'extendedProps' => [
                    'kategori' => $jadwal->kategori,
                    'edit_url' => $isAdmin ? route('jadwal.edit', $jadwal->id) : null,
                    'lokasi'   => $jadwal->lokasi,
                    'pelatih'  => $jadwal->pelatih->nama_lengkap ?? 'Terbuka / Coach Dihapus',
                    'materi'   => $jadwal->materi ?? '-',
                    'jam_text' => $jamMulai . ' - ' . $jamSelesai,
                    'status'   => $jadwal->status
                ]
            ];
        }

        return response()->json($events);
    }
}