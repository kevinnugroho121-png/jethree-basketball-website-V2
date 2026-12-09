<?php

use App\Models\User;
use App\Models\Atlet;
use App\Models\Absensi;
use App\Models\Jadwal;
use App\Models\Tagihan;
use App\Models\Notifikasi;
use App\Models\Pelatih;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('atlet fillable has tanggal_gabung', function () {
    $atlet = new Atlet();
    expect($atlet->getFillable())->toContain('tanggal_gabung');
});

test('api login works with standard password without forcing symbols', function () {
    $user = User::factory()->create([
        'email' => 'coach@jethree.com',
        'password' => bcrypt('simplepass123'),
        'role' => 'pelatih',
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'coach@jethree.com',
        'password' => 'simplepass123',
    ]);

    $response->assertStatus(200)
             ->assertJson([
                 'success' => true,
                 'message' => 'Login Berhasil!',
             ]);
});

test('api payment snap token protects against idor for other athletes', function () {
    $user1 = User::factory()->create(['role' => 'atlet']);
    $atlet1 = Atlet::create([
        'user_id' => $user1->id,
        'nama_lengkap' => 'Atlet Satu',
        'kategori' => 'KU-12',
    ]);

    $user2 = User::factory()->create(['role' => 'atlet']);
    $atlet2 = Atlet::create([
        'user_id' => $user2->id,
        'nama_lengkap' => 'Atlet Dua',
        'kategori' => 'KU-12',
    ]);

    $tagihan2 = Tagihan::create([
        'atlet_id' => $atlet2->id,
        'jenis_tagihan' => 'SPP',
        'bulan' => 10,
        'tahun' => 2026,
        'nominal' => 100000,
        'tanggal_tagihan' => now(),
        'status' => 'Belum Lunas',
    ]);

    // User 1 tries to request snap token for User 2's bill
    $response = $this->actingAs($user1, 'sanctum')->postJson('/api/payment/token', [
        'tagihan_id' => $tagihan2->id,
    ]);

    $response->assertStatus(403)
             ->assertJson([
                 'success' => false,
                 'message' => 'Akses Ditolak! Anda bukan pemilik tagihan ini.',
             ]);
});

test('api owner grafik kehadiran returns valid structure for coach/owner', function () {
    $owner = User::factory()->create(['role' => 'owner']);

    $response = $this->actingAs($owner, 'sanctum')->getJson('/api/owner/grafik-kehadiran?semester=Genap&tahun_ajaran=2025/2026');

    $response->assertStatus(200)
             ->assertJsonStructure([
                 'success',
                 'data' => [
                     '*' => ['bulan', 'total_hadir']
                 ]
             ]);
});

test('web atlet pembayaran protects against idor on create and store', function () {
    Storage::fake('public');

    $user1 = User::factory()->create(['role' => 'atlet']);
    Atlet::create([
        'user_id' => $user1->id,
        'nama_lengkap' => 'Atlet Satu',
        'kategori' => 'KU-12',
    ]);

    $user2 = User::factory()->create(['role' => 'atlet']);
    $atlet2 = Atlet::create([
        'user_id' => $user2->id,
        'nama_lengkap' => 'Atlet Dua',
        'kategori' => 'KU-12',
    ]);

    $tagihan2 = Tagihan::create([
        'atlet_id' => $atlet2->id,
        'jenis_tagihan' => 'SPP',
        'bulan' => 11,
        'tahun' => 2026,
        'nominal' => 150000,
        'tanggal_tagihan' => now(),
        'status' => 'Belum Lunas',
    ]);

    $this->actingAs($user1)
        ->get(route('atlet.pembayaran.create', $tagihan2->id))
        ->assertStatus(403);

    $this->actingAs($user1)
        ->post(route('atlet.pembayaran.store'), [
            'tagihan_ids' => [$tagihan2->id],
            'bukti_pembayaran' => UploadedFile::fake()->image('bukti.jpg'),
        ])
        ->assertStatus(403);
});

test('web notifikasi markAsRead protects against idor for other users', function () {
    $user1 = User::factory()->create(['role' => 'atlet']);
    $user2 = User::factory()->create(['role' => 'atlet']);

    $notif = Notifikasi::create([
        'user_id' => $user2->id,
        'judul' => 'Rahasia',
        'pesan' => 'Pesan pribadi',
        'kategori' => 'sistem',
        'is_read' => false,
    ]);

    $this->actingAs($user1)
        ->get(route('notifikasi.markRead', $notif->id))
        ->assertStatus(403);

    expect((bool) $notif->fresh()->is_read)->toBeFalse();
});

test('web guardian can sign in with normalized whatsapp number', function () {
    $user = User::factory()->create([
        'email' => 'wali-login@jethree.test',
        'phone' => '6281234567890',
        'password' => bcrypt('sandiwali123'),
        'role' => 'atlet',
    ]);

    $this->post(route('login'), ['email' => '081234567890', 'password' => 'sandiwali123'])
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticatedAs($user);
});

test('guardian web portal shows bills for all linked children and keeps rapor locked until registration payment', function () {
    $guardian = User::factory()->create(['role' => 'atlet']);
    $first = Atlet::create(['nama_lengkap' => 'Anak Pertama', 'kategori' => 'KU-12', 'status' => 'Aktif']);
    $second = Atlet::create(['nama_lengkap' => 'Anak Kedua', 'kategori' => 'KU-14', 'status' => 'Aktif']);
    $guardian->athletes()->sync([$first->id, $second->id]);

    foreach ([[$first, 'Anak Pertama'], [$second, 'Anak Kedua']] as [$athlete]) {
        Tagihan::create([
            'atlet_id' => $athlete->id,
            'jenis_tagihan' => 'Pendaftaran & SPP',
            'bulan' => 12,
            'tahun' => 2026,
            'nominal' => 55000,
            'tanggal_tagihan' => now(),
            'status' => 'Belum Lunas',
        ]);
    }

    $this->actingAs($guardian)->get(route('atlet.tagihan.index'))
        ->assertOk()->assertSee('Anak Pertama')->assertSee('Anak Kedua');

    $this->actingAs($guardian)->get(route('atlet.preview_rapor'))
        ->assertRedirect(route('atlet.tagihan.index'));

    $first->tagihans()->update(['status' => 'Lunas']);
    $this->actingAs($guardian)->post(route('atlet.pilih-anak'), ['atlet_id' => $first->id])
        ->assertRedirect(route('atlet.dashboard'));
    $this->actingAs($guardian)->get(route('atlet.preview_rapor'))->assertOk();

    $this->actingAs($guardian)->post(route('atlet.pilih-anak'), ['atlet_id' => $second->id])
        ->assertRedirect(route('atlet.dashboard'));
    $this->actingAs($guardian)->get(route('atlet.preview_rapor'))
        ->assertRedirect(route('atlet.tagihan.index'));
});

test('guardian can submit one manual payment proof for bills belonging to multiple linked children', function () {
    Storage::fake('public');
    $guardian = User::factory()->create(['role' => 'atlet']);
    $first = Atlet::create(['nama_lengkap' => 'Anak Bayar Satu', 'kategori' => 'KU-12', 'status' => 'Aktif']);
    $second = Atlet::create(['nama_lengkap' => 'Anak Bayar Dua', 'kategori' => 'KU-14', 'status' => 'Aktif']);
    $guardian->athletes()->sync([$first->id, $second->id]);
    $bills = collect([$first, $second])->map(fn ($athlete) => Tagihan::create([
        'atlet_id' => $athlete->id,
        'jenis_tagihan' => 'Pendaftaran & SPP',
        'bulan' => 12,
        'tahun' => 2026,
        'nominal' => 55000,
        'tanggal_tagihan' => now(),
        'status' => 'Belum Lunas',
    ]));

    $this->actingAs($guardian)->post(route('atlet.pembayaran.store'), [
        'tagihan_ids' => $bills->pluck('id')->all(),
        'bukti_pembayaran' => UploadedFile::fake()->image('bukti.jpg'),
    ])->assertRedirect(route('atlet.tagihan.index'));

    foreach ($bills as $bill) {
        expect($bill->fresh()->status)->toBe('Menunggu Verifikasi')
            ->and($bill->fresh()->metode_pembayaran)->toBe('Manual Transfer');
    }
    expect(\App\Models\Pembayaran::count())->toBe(2);
});

test('attendance history API returns the selected child monthly summary and scan details', function () {
    $guardian = User::factory()->create(['role' => 'atlet']);
    $athlete = Atlet::create(['nama_lengkap' => 'Atlet Riwayat', 'kategori' => 'KU-12 Putri', 'status' => 'Aktif']);
    $guardian->athletes()->attach($athlete->id);
    Tagihan::create([
        'atlet_id' => $athlete->id, 'jenis_tagihan' => 'Pendaftaran & SPP',
        'bulan' => now()->month, 'tahun' => now()->year, 'nominal' => 55000,
        'tanggal_tagihan' => now()->toDateString(), 'status' => 'Lunas',
    ]);
    $coachUser = User::factory()->create(['role' => 'pelatih', 'name' => 'Coach Riwayat']);
    $coach = Pelatih::create(['user_id' => $coachUser->id, 'nama_lengkap' => 'Coach Riwayat']);
    $schedule = Jadwal::create([
        'pelatih_id' => $coach->id, 'tanggal' => now()->toDateString(),
        'jam_mulai' => '16:00', 'jam_selesai' => '17:30',
        'kategori' => 'KU-12 Putri', 'lokasi' => 'Lapangan A',
    ]);
    $scheduleManual = Jadwal::create([
        'pelatih_id' => $coach->id, 'tanggal' => now()->subDay()->toDateString(),
        'jam_mulai' => '16:00', 'jam_selesai' => '17:30',
        'kategori' => 'KU-12 Putri', 'lokasi' => 'Lapangan B',
    ]);
    Absensi::create([
        'jadwal_id' => $schedule->id, 'atlet_id' => $athlete->id,
        'tanggal_latihan' => now()->toDateString(), 'status' => 'H',
        'pelatih_hadir_id' => $coach->id,
    ]);
    Absensi::create([
        'jadwal_id' => $scheduleManual->id, 'atlet_id' => $athlete->id,
        'tanggal_latihan' => now()->subDay()->toDateString(), 'status' => 'I',
        'catatan' => 'Izin: acara keluarga',
    ]);

    $this->actingAs($guardian, 'sanctum')->getJson('/api/atlet/attendance-history?atlet_id='.$athlete->id)
        ->assertOk()
        ->assertJsonPath('athlete.name', 'Atlet Riwayat')
        ->assertJsonPath('summary.total', 2)
        ->assertJsonPath('summary.hadir', 1)
        ->assertJsonPath('summary.izin', 1)
        ->assertJsonFragment(['attendance_method' => 'QR', 'coach_name' => 'Coach Riwayat'])
        ->assertJsonFragment(['location' => 'Lapangan A']);
});

test('coach QR scan records attendance once and stores the scanning coach', function () {
    $guardian = User::factory()->create(['role' => 'atlet']);
    $athlete = Atlet::create(['nama_lengkap' => 'Atlet QR', 'kategori' => 'KU-12 Putri', 'status' => 'Aktif']);
    $guardian->athletes()->attach($athlete->id);
    Tagihan::create([
        'atlet_id' => $athlete->id, 'jenis_tagihan' => 'Pendaftaran & SPP',
        'bulan' => now()->month, 'tahun' => now()->year, 'nominal' => 55000,
        'tanggal_tagihan' => now()->toDateString(), 'status' => 'Lunas',
    ]);
    $qr = $this->actingAs($guardian, 'sanctum')
        ->getJson('/api/atlet/attendance-qr?atlet_id='.$athlete->id)
        ->assertOk()->json('qr_token');

    $coachUser = User::factory()->create(['role' => 'pelatih']);
    $coach = Pelatih::create(['user_id' => $coachUser->id, 'nama_lengkap' => 'Coach Scan']);
    $schedule = Jadwal::create([
        'pelatih_id' => $coach->id, 'tanggal' => now('Asia/Jakarta')->toDateString(),
        'jam_mulai' => '16:00', 'jam_selesai' => '17:30',
        'kategori' => 'KU-12 Putri', 'lokasi' => 'Lapangan QR',
    ]);
    $client = $this->actingAs($coachUser, 'sanctum');
    $client->postJson("/api/pelatih/jadwal/{$schedule->id}/attendance/open")->assertOk();
    $client->postJson("/api/pelatih/jadwal/{$schedule->id}/attendance/scan", ['qr_token' => $qr])
        ->assertOk()->assertJsonPath('already_recorded', false);
    $client->postJson("/api/pelatih/jadwal/{$schedule->id}/attendance/scan", ['qr_token' => $qr])
        ->assertOk()->assertJsonPath('already_recorded', true);

    $this->assertDatabaseHas('absensis', [
        'jadwal_id' => $schedule->id, 'atlet_id' => $athlete->id,
        'status' => 'H', 'pelatih_hadir_id' => $coach->id,
    ]);
    $this->assertDatabaseCount('absensis', 1);
});

test('public cek wa endpoint does not expose parent name', function () {
    $user = User::factory()->create(['role' => 'atlet']);
    Atlet::create([
        'user_id' => $user->id,
        'nama_lengkap' => 'Atlet Tiga',
        'kategori' => 'KU-12',
        'no_hp_orang_tua' => '081234567890',
        'nama_orang_tua' => 'Budi Santoso',
    ]);

    $response = $this->postJson(route('public.checkWa'), [
        'no_hp' => '081234567890',
    ]);

    $response->assertStatus(200)
             ->assertExactJson(['status' => 'ditemukan']);
});

test('api owner broadcast rejects pelatih role and allows owner', function () {
    $pelatih = User::factory()->create(['role' => 'pelatih']);
    $owner = User::factory()->create(['role' => 'owner']);

    $this->actingAs($pelatih, 'sanctum')
        ->postJson('/api/owner/broadcast', [
            'judul' => 'Tes',
            'pesan' => 'Isi pesan',
        ])
        ->assertStatus(403);

    $this->actingAs($owner, 'sanctum')
        ->postJson('/api/owner/broadcast', [
            'judul' => 'Tes Owner',
            'pesan' => 'Pengumuman resmi',
        ])
        ->assertStatus(200)
        ->assertJson(['success' => true]);
});

test('admin atlet store automatically compresses large profile photo to at most 200 kb', function () {
    Storage::fake('public');
    $admin = User::factory()->create(['role' => 'admin']);

    // Buat gambar PNG noise acak > 200 KB menggunakan GD
    $img = imagecreatetruecolor(1200, 1200);
    for ($y = 0; $y < 1200; $y += 4) {
        for ($x = 0; $x < 1200; $x += 4) {
            $color = imagecolorallocate($img, ($x * 7 + $y) % 256, ($y * 13 + $x) % 256, ($x + $y * 3) % 256);
            imagefilledrectangle($img, $x, $y, $x + 3, $y + 3, $color);
        }
    }
    $tmpPath = tempnam(sys_get_temp_dir(), 'j3img') . '.png';
    imagepng($img, $tmpPath, 0);
    imagedestroy($img);

    expect(filesize($tmpPath))->toBeGreaterThan(200 * 1024);
    $uploaded = new UploadedFile($tmpPath, 'besar.png', 'image/png', null, true);

    $response = $this->actingAs($admin)->post(route('atlet.store'), [
        'email' => 'atletkompres@jethree.com',
        'password' => 'Jethree@2025',
        'nama_lengkap' => 'Atlet Kompres',
        'tempat_lahir' => 'Kediri',
        'tanggal_lahir' => '2012-05-10',
        'jenis_kelamin' => 'Laki-laki',
        'jenjang_sekolah' => 'SMP',
        'nama_sekolah' => 'SMPN 1 Kediri',
        'kategori' => 'KU-14 Putra',
        'nama_orang_tua' => 'Wali Kompres',
        'no_hp_orang_tua' => '081299988877',
        'foto_profil' => $uploaded,
    ]);

    $response->assertRedirect(route('atlet.index'));
    $atlet = Atlet::where('nama_lengkap', 'Atlet Kompres')->firstOrFail();
    expect($atlet->foto_profil)->not->toBeNull();
    Storage::disk('public')->assertExists($atlet->foto_profil);
    expect(Storage::disk('public')->size($atlet->foto_profil))->toBeLessThanOrEqual(200 * 1024);

    @unlink($tmpPath);
});



