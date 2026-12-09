<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPengaturanTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'id_user' => 'USR-SET-ADM-01',
            'nama' => 'Admin Pengaturan',
            'email' => 'admin.setting@example.test',
            'password' => Hash::make('Palanro#2026'),
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_update_seo_and_website_settings_and_render_in_public_layout(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)->get(route('admin.pengaturan'))
            ->assertStatus(200)
            ->assertSee('Pengaturan SEO & Metadata', false);

        $response = $this->actingAs($admin)->post(route('admin.pengaturan.update'), [
            'seo_meta_title' => 'Portal Resmi Palanro SEO',
            'seo_meta_description' => 'Deskripsi SEO khusus Kelurahan Palanro.',
            'seo_meta_keywords' => 'palanro, barru, layanan',
            'seo_robots' => 'index, follow',
            'maintenance_enabled' => '0',
            'maintenance_title' => 'Sedang Pemeliharaan',
            'maintenance_message' => 'Silakan tunggu sebentar.',
            'site_name' => 'Kelurahan Palanro Digital',
            'site_tagline' => 'Kec. Mallusetasi',
            'site_announcement' => 'Pengumuman baru',
            'site_contact_email' => 'palanro@example.test',
            'site_contact_phone' => '081234567890',
            'site_footer_copyright' => 'Hak Cipta 2026',
            'allow_registration' => '1',
        ]);

        $response->assertRedirect(route('admin.pengaturan'));
        $response->assertSessionHas('success');

        $this->get(route('profil'))
            ->assertStatus(200)
            ->assertSee('Deskripsi SEO khusus Kelurahan Palanro.');
    }

    public function test_maintenance_mode_blocks_public_within_schedule_and_allows_admin_and_after_end(): void
    {
        $admin = $this->createAdmin();

        SiteSetting::setMany([
            'maintenance_enabled' => '1',
            'maintenance_start' => now()->subHour()->format('Y-m-d\TH:i'),
            'maintenance_end' => now()->addHour()->format('Y-m-d\TH:i'),
            'maintenance_title' => 'Pemeliharaan Terjadwal',
            'maintenance_message' => 'Server sedang diperbarui.',
        ]);

        // Public gets 503 maintenance page
        $this->get(route('home'))
            ->assertStatus(503)
            ->assertSee('Pemeliharaan Terjadwal');

        // Login & Admin settings stay accessible
        $this->get(route('login'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.pengaturan'))->assertStatus(200);

        // Once maintenance_end is in the past, public site automatically comes back online
        SiteSetting::setMany([
            'maintenance_end' => now()->subMinute()->format('Y-m-d\TH:i'),
        ]);

        $this->get(route('home'))->assertStatus(200);
    }
}
