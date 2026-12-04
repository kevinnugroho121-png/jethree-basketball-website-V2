<?php

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'tempat_lahir' => 'Kediri',
        'tgl_lahir' => '2015-05-10',
        'jenis_kelamin' => 'Laki-laki',
        'no_hp' => '081234567890',
        'jenjang_sekolah' => 'SD',
        'nama_sekolah' => 'SDN 1 Kediri',
        'nama_ortu' => 'Budi Santoso',
        'no_hp_ortu' => '081234567891',
    ]);

    $response->assertRedirect(route('login'));
    $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    $this->assertDatabaseHas('atlets', ['nama_lengkap' => 'Test User']);
});
