<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Atlet;

class AuthController extends Controller
{
    // === FUNGSI LOGIN ===
    public function login(Request $request)
    {
        $request->validate([
            'identifier' => 'required_without:email|string|max:255',
            'email' => 'required_without:identifier|string|max:255',
            'password' => 'required|string',
        ], [
            'identifier.required_without' => 'Email atau nomor WhatsApp wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $identifier = trim((string) ($request->input('identifier') ?: $request->input('email')));
        $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;
        $normalizedPhone = $this->normalizePhone($identifier);

        $user = $isEmail
            ? User::where('email', strtolower($identifier))->first()
            : User::where('phone', $normalizedPhone)->first();

        // Compatibility for existing accounts: their parent number is stored on the athlete row.
        if (!$user && !$isEmail) {
            $athlete = Atlet::whereNotNull('no_hp_orang_tua')->get(['user_id', 'no_hp_orang_tua'])
                ->first(fn ($row) => $this->normalizePhone($row->no_hp_orang_tua) === $normalizedPhone);
            $user = $athlete?->user;
        }

        $credentials = $user?->email
            ? ['email' => $user->email]
            : ['phone' => $user?->phone];
        if (!$user || !Auth::attempt($credentials + ['password' => $request->input('password')])) {
            return response()->json([
                'success' => false,
                'message' => 'Login gagal. Periksa email/nomor WhatsApp dan password.',
            ], 401);
        }

        // Load relasi data agar lengkap (Owner diikutkan ke dalam rumpun pelatih)
        if ($user->role == 'atlet') {
            $user->load(['atlet', 'athletes']);
        } elseif ($user->role == 'pelatih' || $user->role == 'owner') {
            $user->load('pelatih');
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success'      => true,
            'message'      => 'Login Berhasil!',
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'user'         => $user,
        ]);
    }

    // === FUNGSI LOGOUT ===
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil'
        ]);
    }

    // === FUNGSI CEK PROFIL ===
    public function profile(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        
        // Load data tambahan sesuai role masing-masing secara lengkap
        if ($user->role == 'atlet') {
            $user->load(['atlet', 'athletes']);
        } elseif ($user->role == 'pelatih' || $user->role == 'owner') {
            // 💡 REVISI: Diubah menjadi kategoris (pakai s) sesuai dengan nama fungsi di Model Pelatih
            $user->load(['pelatih.kategoris']); 
        }

        return response()->json([
            'success' => true,
            'message' => 'Data Profil User Sukses Sinkron',
            'role'    => $user->role, // Memudahkan Flutter untuk cek role via if-else dashboard
            'data'    => $user
        ]);
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (str_starts_with($digits, '0')) return '62' . substr($digits, 1);
        if (str_starts_with($digits, '8')) return '62' . $digits;
        return $digits;
    }

    // =========================================================================
    // [BARU] 4. UPDATE FOTO PROFIL MANDIRI VIA MOBILE (POIN 19)
    // =========================================================================
    public function updateFotoProfil(Request $request)
    {
        // REVISI POIN 19: Ubah 'file' menjadi 'image' agar Laravel mengecek header asli gambar (Anti-Shell Bypass)
        $request->validate([
            'foto_profil' => 'required|image|mimes:jpeg,png,jpg|max:10240',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Simpan gambar dengan kompresi otomatis <= 200 KB & nama steril
        $path = $this->storeCompressedImage($request->file('foto_profil'), 'foto-profil', 200, 900, 'avatar_');

        // Skenario A: Jika yang login adalah Atlet
        if ($user->role == 'atlet') {
            $atlet = \App\Models\Atlet::where('user_id', $user->id)->first();
            if ($atlet) {
                // Hapus file foto lama di storage jika sebelumnya sudah ada
                if ($atlet->foto_profil) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($atlet->foto_profil);
                }
                $atlet->update(['foto_profil' => $path]);
            }
        } 
        // Skenario B: Jika yang login adalah Pelatih atau Owner (Poin 69)
        elseif ($user->role == 'pelatih' || $user->role == 'owner') {
            $pelatih = \App\Models\Pelatih::where('user_id', $user->id)->first();
            if ($pelatih) {
                // Hapus file foto lama di storage jika sebelumnya sudah ada
                if ($pelatih->foto_profil) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($pelatih->foto_profil);
                }
                $pelatih->update(['foto_profil' => $path]);
            }
        }

        // 💡 SUNTIKAN BARU: Load ulang relasi data terbaru agar data yang dikirim ke mobile sudah terupdate
        if ($user->role == 'atlet') {
            $user->load('atlet');
        } elseif ($user->role == 'pelatih' || $user->role == 'owner') {
            $user->load('pelatih');
        }

        return response()->json([
            'success'   => true,
            'message'   => 'Foto profil berhasil diperbarui!',
            'foto_url'  => url('storage/' . $path),
            'user'      => $user
        ]);
    }
}
