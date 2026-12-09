<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Atlet;
use App\Models\Jadwal;
use App\Models\Pelatih;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttendanceQrController extends Controller
{
    public function token(Request $request)
    {
        $request->validate(['atlet_id' => ['nullable', 'integer']]);
        $user = $request->user();
        $ids = $user->athletes()->pluck('atlets.id')->merge($user->atlet ? [$user->atlet->id] : [])->unique();
        $athleteId = $request->input('atlet_id', $ids->first());
        if (!$athleteId || !$ids->contains((int) $athleteId)) {
            return response()->json(['success' => false, 'message' => 'Profil atlet tidak terhubung ke akun ini.'], 403);
        }

        $athlete = Atlet::findOrFail($athleteId);
        $issuedAt = now()->timestamp;
        $token = Crypt::encryptString($athlete->id . '|' . $issuedAt . '|' . bin2hex(random_bytes(8)));

        return response()->json([
            'success' => true,
            'qr_token' => $token,
            'expires_at' => now()->addSeconds(120)->toIso8601String(),
            'athlete' => ['id' => $athlete->id, 'name' => $athlete->nama_lengkap, 'category' => $athlete->kategori],
        ]);
    }

    public function open(Request $request, int $jadwalId)
    {
        $jadwal = Jadwal::findOrFail($jadwalId);
        $this->authorizeCoach($request, $jadwal);
        if (!$jadwal->tanggal || Carbon::parse($jadwal->tanggal)->toDateString() !== now('Asia/Jakarta')->toDateString()) {
            return response()->json(['success' => false, 'message' => 'Sesi absensi hanya dapat dibuka pada tanggal jadwal.'], 422);
        }
        if ($jadwal->absensi_ditutup_at) {
            return response()->json(['success' => false, 'message' => 'Sesi absensi sudah ditutup.'], 409);
        }
        $jadwal->forceFill(['absensi_dibuka_at' => $jadwal->absensi_dibuka_at ?? now()])->save();
        return response()->json(['success' => true, 'message' => 'Sesi scan absensi dibuka.']);
    }

    public function scan(Request $request, int $jadwalId)
    {
        $request->validate(['qr_token' => ['required', 'string', 'max:2048']]);
        $jadwal = Jadwal::findOrFail($jadwalId);
        $this->authorizeCoach($request, $jadwal);
        if (!$jadwal->absensi_dibuka_at || $jadwal->absensi_ditutup_at) {
            return response()->json(['success' => false, 'message' => 'Sesi scan belum dibuka atau sudah ditutup.'], 409);
        }

        try {
            [$athleteId, $issuedAt] = array_pad(explode('|', Crypt::decryptString($request->qr_token)), 3, null);
        } catch (\Throwable) {
            return response()->json(['success' => false, 'message' => 'QR tidak valid. Minta atlet membuka ulang QR-nya.'], 422);
        }
        if (!ctype_digit((string) $athleteId) || !is_numeric($issuedAt) || now()->timestamp - (int) $issuedAt > 120 || (int) $issuedAt > now()->timestamp + 10) {
            return response()->json(['success' => false, 'message' => 'QR kedaluwarsa. Minta atlet membuka ulang QR-nya.'], 422);
        }

        $athlete = Atlet::whereKey($athleteId)->where('status', 'Aktif')->first();
        if (!$athlete || !$this->isOnRoster($jadwal, $athlete)) {
            return response()->json(['success' => false, 'message' => 'Atlet tidak terdaftar di jadwal ini.'], 422);
        }
        $existing = Absensi::where('jadwal_id', $jadwal->id)->where('atlet_id', $athlete->id)->first();
        if ($existing?->status === 'H') {
            return response()->json(['success' => true, 'already_recorded' => true, 'message' => 'Sudah tercatat hadir.', 'athlete' => $this->athleteSummary($athlete)]);
        }

        $attendance = $existing ?? new Absensi();
        $attendance->fill([
            'jadwal_id' => $jadwal->id,
            'atlet_id' => $athlete->id,
            'tanggal_latihan' => $jadwal->tanggal,
            'status' => 'H',
            'catatan' => null,
            'pelatih_hadir_id' => $this->coachId($request),
        ])->save();

        return response()->json(['success' => true, 'already_recorded' => false, 'message' => 'Hadir tercatat.', 'athlete' => $this->athleteSummary($athlete)]);
    }

    public function manual(Request $request, int $jadwalId)
    {
        $data = $request->validate([
            'atlet_id' => ['required', 'integer'],
            'status' => ['required', 'in:H,I,S'],
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);
        $jadwal = Jadwal::findOrFail($jadwalId);
        $this->authorizeCoach($request, $jadwal);
        if (!$jadwal->absensi_dibuka_at || $jadwal->absensi_ditutup_at) {
            return response()->json(['success' => false, 'message' => 'Sesi manual belum dibuka atau sudah ditutup.'], 409);
        }
        $athlete = Atlet::whereKey($data['atlet_id'])->where('status', 'Aktif')->first();
        if (!$athlete || !$this->isOnRoster($jadwal, $athlete)) {
            return response()->json(['success' => false, 'message' => 'Atlet tidak terdaftar di jadwal ini.'], 422);
        }
        $attendance = Absensi::firstOrNew(['jadwal_id' => $jadwal->id, 'atlet_id' => $athlete->id]);
        $attendance->fill([
            'tanggal_latihan' => $jadwal->tanggal,
            'status' => $data['status'],
            'catatan' => 'Manual: ' . $data['reason'],
            'pelatih_hadir_id' => $this->coachId($request),
        ])->save();

        return response()->json(['success' => true, 'message' => 'Absensi manual tercatat.', 'athlete' => $this->athleteSummary($athlete)]);
    }

    public function close(Request $request, int $jadwalId)
    {
        $jadwal = Jadwal::findOrFail($jadwalId);
        $this->authorizeCoach($request, $jadwal);
        if (!$jadwal->absensi_dibuka_at) return response()->json(['success' => false, 'message' => 'Sesi belum dibuka.'], 409);
        if ($jadwal->absensi_ditutup_at) return response()->json(['success' => true, 'message' => 'Sesi sudah ditutup.']);

        DB::transaction(function () use ($jadwal) {
            foreach ($this->roster($jadwal)->get() as $athlete) {
                Absensi::firstOrCreate(
                    ['jadwal_id' => $jadwal->id, 'atlet_id' => $athlete->id],
                    ['tanggal_latihan' => $jadwal->tanggal, 'status' => 'A', 'catatan' => null]
                );
            }
            $jadwal->forceFill(['absensi_ditutup_at' => now()])->save();
        });

        return response()->json(['success' => true, 'message' => 'Sesi ditutup. Atlet yang belum tercatat hadir menjadi Alpha.']);
    }

    private function authorizeCoach(Request $request, Jadwal $jadwal): void
    {
        $user = $request->user();
        if (in_array($user->role, ['owner', 'admin'], true)) return;
        $coach = Pelatih::where('user_id', $user->id)->first();
        $assigned = $coach && ((int) $jadwal->pelatih_id === (int) $coach->id
            || $jadwal->pelatihHadirs()->where('pelatihs.id', $coach->id)->exists());
        if (!$assigned) abort(403, 'Jadwal ini bukan jadwal pelatih yang sedang bertugas.');
    }

    private function coachId(Request $request): ?int
    {
        return Pelatih::where('user_id', $request->user()->id)->value('id');
    }

    private function roster(Jadwal $jadwal)
    {
        $category = explode(' ', (string) $jadwal->kategori)[0];
        return Atlet::where('status', 'Aktif')->where('kategori', 'LIKE', '%' . $category . '%');
    }

    private function isOnRoster(Jadwal $jadwal, Atlet $athlete): bool
    {
        $category = explode(' ', (string) $jadwal->kategori)[0];
        return str_contains((string) $athlete->kategori, $category);
    }

    private function athleteSummary(Atlet $athlete): array
    {
        return ['id' => $athlete->id, 'name' => $athlete->nama_lengkap, 'category' => $athlete->kategori];
    }
}
