<?php

namespace Tests\Feature;

use App\Models\Atlet;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuardianRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guardian_can_register_multiple_children_and_login_with_phone(): void
    {
        $response = $this->postJson('/api/register', [
            'guardian_name' => 'Orang Tua Contoh',
            'phone' => '081234567890',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'children' => [
                ['name' => 'Atlet SD', 'date_of_birth' => '2015-03-01', 'gender' => 'Laki-laki', 'school_level' => 'SD', 'school_name' => 'SD A'],
                ['name' => 'Atlet SMP', 'date_of_birth' => '2012-04-01', 'gender' => 'Perempuan', 'school_level' => 'SMP', 'school_name' => 'SMP B'],
            ],
        ]);

        $response->assertCreated()->assertJsonPath('success', true)->assertJsonCount(2, 'user.athletes');
        $this->assertDatabaseHas('users', ['phone' => '6281234567890', 'email' => null, 'role' => 'atlet']);
        $this->assertDatabaseCount('wali_atlet', 2);
        $this->assertDatabaseHas('tagihans', ['nominal' => 55000]);
        $this->assertDatabaseHas('tagihans', ['nominal' => 85000]);

        $this->postJson('/api/login', ['identifier' => '081234567890', 'password' => 'Password123!'])
            ->assertOk()->assertJsonPath('success', true);
    }

    public function test_guardian_registration_rejects_school_level_without_configured_rate(): void
    {
        $response = $this->postJson('/api/register', [
            'guardian_name' => 'Orang Tua Contoh',
            'phone' => '081234567890',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'children' => [
                ['name' => 'Atlet SMA', 'date_of_birth' => '2009-03-01', 'gender' => 'Laki-laki', 'school_level' => 'SMA', 'school_name' => 'SMA C'],
            ],
        ]);

        $response->assertUnprocessable();
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('atlets', 0);
    }

    public function test_unpaid_guardian_can_view_bills_but_premium_api_is_locked(): void
    {
        $registration = $this->postJson('/api/register', [
            'guardian_name' => 'Wali Belum Bayar',
            'phone' => '081234567891',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'children' => [
                ['name' => 'Atlet Pending', 'date_of_birth' => '2015-03-01', 'gender' => 'Laki-laki', 'school_level' => 'SD', 'school_name' => 'SD A'],
            ],
        ])->assertCreated();

        $token = $registration->json('access_token');
        $this->withToken($token)->getJson('/api/tagihan')->assertOk();
        $this->withToken($token)->getJson('/api/atlet/rapor')->assertStatus(423)->assertJsonPath('locked', true);
    }
}
