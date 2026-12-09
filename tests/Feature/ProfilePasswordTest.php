<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfilePasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_update_password(): void
    {
        $response = $this->put('/profil-saya/password', [
            'current_password' => 'oldpassword123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect('/login');
    }

    public function test_user_cannot_update_password_with_incorrect_current_password(): void
    {
        $user = User::factory()->make([
            'id_user' => 'USR-TEST-001',
            'password' => Hash::make('correctpassword123'),
        ]);

        $response = $this->actingAs($user)->put('/profil-saya/password', [
            'current_password' => 'wrongpassword123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertSessionHasErrors('current_password');
    }

    public function test_user_cannot_update_password_with_unconfirmed_password(): void
    {
        $user = User::factory()->make([
            'id_user' => 'USR-TEST-002',
            'password' => Hash::make('currentpassword123'),
        ]);

        $response = $this->actingAs($user)->put('/profil-saya/password', [
            'current_password' => 'currentpassword123',
            'password' => 'newpassword123',
            'password_confirmation' => 'differentpassword123',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_user_cannot_update_password_with_weak_password(): void
    {
        $user = User::factory()->create([
            'id_user' => 'USR-TEST-003',
            'password' => Hash::make('OldPass#2026'),
            'role' => 'warga',
        ]);

        $response = $this->actingAs($user)->put('/profil-saya/password', [
            'current_password' => 'OldPass#2026',
            'password' => 'weakpass123',
            'password_confirmation' => 'weakpass123',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_user_can_update_password_with_strong_password_and_receives_new_jwt_cookie(): void
    {
        $user = User::factory()->create([
            'id_user' => 'USR-TEST-004',
            'password' => Hash::make('OldPass#2026'),
            'role' => 'warga',
        ]);

        $response = $this->actingAs($user)->put('/profil-saya/password', [
            'current_password' => 'OldPass#2026',
            'password' => 'NewPass#2026',
            'password_confirmation' => 'NewPass#2026',
        ]);

        $response->assertRedirect(route('profile'));
        $response->assertSessionHas('success_password');
        $response->assertCookie('kelpalanro_jwt_warga');
        $this->assertTrue(Hash::check('NewPass#2026', $user->fresh()->password));
    }

    public function test_changing_email_requires_current_password(): void
    {
        $user = User::factory()->create([
            'id_user' => 'USR-TEST-005',
            'email' => 'lama@example.com',
            'password' => Hash::make('OldPass#2026'),
            'role' => 'warga',
        ]);

        $response = $this->actingAs($user)->put('/profil-saya', [
            'nama' => $user->nama,
            'email' => 'baru@example.com',
            'nik' => '7311000000000301',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Barru',
            'tanggal_lahir' => '2000-01-01',
            'kewarganegaraan' => 'WNI',
            'agama' => 'Islam',
            'pekerjaan' => 'Wiraswasta',
            'alamat' => 'Kelurahan Palanro',
            'no_hp' => '081234567890',
            'status_pernikahan' => 'jejaka',
        ]);

        $response->assertSessionHasErrors('current_password');
        $this->assertSame('lama@example.com', $user->fresh()->email);
    }

    public function test_user_can_revoke_other_sessions_with_valid_password(): void
    {
        $user = User::factory()->create([
            'id_user' => 'USR-TEST-006',
            'password' => Hash::make('OldPass#2026'),
            'role' => 'warga',
        ]);

        $badResponse = $this->actingAs($user)->post('/profil-saya/logout-semua', [
            'session_password' => 'SalahPass#2026',
        ]);
        $badResponse->assertSessionHasErrors('session_password');

        $okResponse = $this->actingAs($user)->post('/profil-saya/logout-semua', [
            'session_password' => 'OldPass#2026',
        ]);
        $okResponse->assertRedirect(route('profile') . '#keamanan');
        $okResponse->assertSessionHas('success_password');
        $okResponse->assertCookie('kelpalanro_jwt_warga');
    }
}
