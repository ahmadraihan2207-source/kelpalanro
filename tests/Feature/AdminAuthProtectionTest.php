<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthProtectionTest extends TestCase
{
    use RefreshDatabase;

    private function adminRoutes(): array
    {
        return [
            route('admin.dashboard'),
            route('admin.surat'),
            route('admin.pengaduan'),
            route('admin.berita'),
            route('admin.berita.create'),
            route('admin.profil'),
            route('admin.warga'),
            route('admin.profile'),
        ];
    }

    public function test_guest_is_redirected_to_login_for_all_admin_pages(): void
    {
        foreach ($this->adminRoutes() as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_citizen_cannot_access_any_admin_pages(): void
    {
        $citizen = User::create([
            'id_user' => 'USR-WRG-PROTECT-001',
            'nama' => 'Warga Biasa',
            'email' => 'warga-protect@example.com',
            'password' => Hash::make('Palanro#2026'),
            'role' => 'warga',
        ]);

        foreach ($this->adminRoutes() as $url) {
            $this->actingAs($citizen)->get($url)->assertStatus(403);
        }
    }

    public function test_admin_can_access_all_admin_pages(): void
    {
        $admin = User::create([
            'id_user' => 'USR-ADM-PROTECT-001',
            'nama' => 'Lurah Palanro',
            'email' => 'admin-protect@example.com',
            'password' => Hash::make('Palanro#2026'),
            'role' => 'admin',
        ]);

        foreach ($this->adminRoutes() as $url) {
            $this->actingAs($admin)->get($url)->assertStatus(200);
        }
    }
}
