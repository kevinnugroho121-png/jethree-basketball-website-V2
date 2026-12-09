<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Atlet;
use App\Models\Notifikasi;
use App\Models\Tagihan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class RegistrationController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'guardian_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'children' => ['required', 'array', 'min:1', 'max:8'],
            'children.*.name' => ['required', 'string', 'max:255'],
            'children.*.date_of_birth' => ['required', 'date', 'before:-5 years'],
            'children.*.gender' => ['required', 'in:Laki-laki,Perempuan'],
            'children.*.school_level' => ['required', 'in:SD,SMP,SMA'],
            'children.*.school_name' => ['required', 'string', 'max:255'],
            'children.*.phone' => ['nullable', 'string', 'max:30'],
            'children.*.address' => ['nullable', 'string', 'max:2000'],
        ]);

        $phone = $this->normalizePhone($data['phone']);
        if (strlen($phone) < 9 || strlen($phone) > 15) {
            throw ValidationException::withMessages(['phone' => 'Nomor WhatsApp tidak valid.']);
        }

        $rates = config('academy.spp_rates', []);
        foreach ($data['children'] as $index => $child) {
            if (empty($rates[$child['school_level']])) {
                throw ValidationException::withMessages([
                    "children.$index.school_level" => 'Tarif SPP untuk tingkat sekolah ini belum tersedia. Hubungi admin akademi.',
                ]);
            }
            if (Atlet::where('nama_lengkap', $child['name'])
                ->whereDate('tanggal_lahir', $child['date_of_birth'])->exists()) {
                throw ValidationException::withMessages([
                    "children.$index.name" => 'Atlet dengan nama dan tanggal lahir tersebut sudah terdaftar.',
                ]);
            }
        }

        $existing = User::where('phone', $phone)->first();
        if (!$existing) {
            $existing = Atlet::whereNotNull('user_id')->get(['user_id', 'no_hp_orang_tua'])
                ->first(fn ($row) => $this->normalizePhone((string) $row->no_hp_orang_tua) === $phone)?->user;
        }
        if (!empty($data['email']) && User::where('email', $data['email'])->when($existing, fn ($q) => $q->where('id', '!=', $existing->id))->exists()) {
            throw ValidationException::withMessages(['email' => 'Email sudah digunakan akun lain.']);
        }
        if ($existing && !\Illuminate\Support\Facades\Hash::check($data['password'], $existing->password)) {
            throw ValidationException::withMessages([
                'phone' => 'Nomor WhatsApp sudah terhubung ke akun. Masuk dengan password akun tersebut untuk menambahkan anak.',
            ]);
        }

        $user = DB::transaction(function () use ($data, $phone, $rates, $existing) {
            $user = $existing ?? User::create([
                'name' => $data['guardian_name'], 'email' => $data['email'] ?? null,
                'phone' => $phone, 'password' => Hash::make($data['password']), 'role' => 'atlet',
            ]);
            if ($existing) {
                $user->update(['phone' => $user->phone ?: $phone, 'name' => $user->name ?: $data['guardian_name']]);
                if (!$user->email && !empty($data['email'])) $user->update(['email' => $data['email']]);
            }

            foreach ($data['children'] as $index => $child) {
                $age = Carbon::parse($child['date_of_birth'])->age;
                $ku = match (true) {
                    $age <= 10 => 'KU-10',
                    $age <= 12 => 'KU-12',
                    $age <= 14 => 'KU-14',
                    $age <= 16 => 'KU-16',
                    default => 'KU-18',
                };
                $kategori = $ku . ($child['gender'] === 'Laki-laki' ? ' Putra' : ' Putri');

                $atlet = Atlet::create([
                    'user_id' => !$existing && $index === 0 ? $user->id : null,
                    'nama_lengkap' => $child['name'],
                    'tanggal_lahir' => $child['date_of_birth'],
                    'jenis_kelamin' => $child['gender'],
                    'jenjang_sekolah' => $child['school_level'],
                    'nama_sekolah' => $child['school_name'],
                    'no_hp_atlet' => $child['phone'] ?? null,
                    'alamat' => $child['address'] ?? null,
                    'nama_orang_tua' => $data['guardian_name'],
                    'no_hp_orang_tua' => $phone,
                    'kategori' => $kategori,
                    'posisi' => 'Belum Ditentukan',
                    'status' => 'Pending',
                    'tanggal_gabung' => now()->toDateString(),
                ]);

                $user->athletes()->attach($atlet->id);
                Tagihan::create([
                    'atlet_id' => $atlet->id,
                    'jenis_tagihan' => 'Pendaftaran & SPP',
                    'bulan' => now()->month,
                    'tahun' => now()->year,
                    'nominal' => $rates[$child['school_level']],
                    'tanggal_tagihan' => now()->toDateString(),
                    'status' => 'Belum Lunas',
                ]);
            }

            Notifikasi::create([
                'user_id' => $user->id,
                'target_role' => 'atlet',
                'judul' => 'Akun wali berhasil dibuat',
                'pesan' => 'Selesaikan tagihan pendaftaran agar fitur akademi dapat digunakan.',
                'kategori' => 'tagihan',
                'is_read' => false,
            ]);

            return $user->load(['athletes.tagihans']);
        });

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Akun wali berhasil dibuat. Selesaikan pembayaran untuk membuka fitur akademi.',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ], 201);
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }
        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }
        return $digits;
    }
}
