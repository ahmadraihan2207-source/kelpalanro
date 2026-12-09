<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminProfileSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(string $password = 'AdminPass#2026'): User
    {
        return User::create([
            'id_user' => 'USR-ADM-SEC-01',
            'nama' => 'Admin Keamanan',
            'email' => 'admin.sec@example.test',
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);
    }

    public function test_admin_cannot_change_password_or_email_without_current_password(): void
    {
        $admin = $this->createAdmin();

        $resPass = $this->actingAs($admin)->post(route('admin.profile.update'), [
            'nama' => $admin->nama,
            'email' => $admin->email,
            'password' => 'NewAdmin#2026',
            'password_confirmation' => 'NewAdmin#2026',
        ]);
        $resPass->assertSessionHasErrors('current_password');

        $resEmail = $this->actingAs($admin)->post(route('admin.profile.update'), [
            'nama' => $admin->nama,
            'email' => 'baru.admin@example.test',
        ]);
        $resEmail->assertSessionHasErrors('current_password');
    }

    public function test_admin_cannot_set_weak_password(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->post(route('admin.profile.update'), [
            'nama' => $admin->nama,
            'email' => $admin->email,
            'current_password' => 'AdminPass#2026',
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_admin_can_update_password_with_strong_password_and_receives_fresh_jwt_cookie(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->post(route('admin.profile.update'), [
            'nama' => $admin->nama,
            'email' => $admin->email,
            'current_password' => 'AdminPass#2026',
            'password' => 'StrongAdmin#2026',
            'password_confirmation' => 'StrongAdmin#2026',
        ]);

        $response->assertRedirect(route('admin.profile'));
        $response->assertSessionHas('success');
        $response->assertCookie('kelpalanro_jwt_admin');
        $this->assertTrue(Hash::check('StrongAdmin#2026', $admin->fresh()->password));
    }

    public function test_admin_can_revoke_other_sessions_with_valid_password(): void
    {
        $admin = $this->createAdmin();

        $bad = $this->actingAs($admin)->post(route('admin.profile.sessions.logout'), [
            'session_password' => 'Salah#2026',
        ]);
        $bad->assertSessionHasErrors('session_password');

        $ok = $this->actingAs($admin)->post(route('admin.profile.sessions.logout'), [
            'session_password' => 'AdminPass#2026',
        ]);
        $ok->assertRedirect(route('admin.profile'));
        $ok->assertSessionHas('success');
        $ok->assertCookie('kelpalanro_jwt_admin');
    }
}
