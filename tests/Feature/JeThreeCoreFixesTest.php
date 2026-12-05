<?php

use App\Models\User;
use App\Models\Atlet;
use App\Models\Tagihan;
use App\Models\Notifikasi;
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



