<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ReusableAlertsTest extends TestCase
{
    use RefreshDatabase;

    public function test_no_native_browser_alert_confirm_or_prompt_calls_remain_in_blade_views(): void
    {
        $viewsPath = resource_path('views');
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($viewsPath));

        foreach ($iterator as $file) {
            if (! $file->isFile() || $file->getExtension() !== 'php') {
                continue;
            }

            $content = file_get_contents($file->getPathname());
            $this->assertDoesNotMatchRegularExpression(
                '/\b(alert|confirm|prompt)\s*\(/',
                $content,
                'Native browser dialog found in ' . $file->getPathname()
            );
        }
    }

    public function test_public_admin_and_auth_pages_render_reusable_alert_and_confirm_components(): void
    {
        $admin = User::create([
            'id_user' => 'USR-ADM-ALT-001',
            'nama' => 'Admin Alert',
            'email' => 'admin-alert@example.com',
            'password' => Hash::make('Palanro#2026'),
            'role' => 'admin',
        ]);

        Berita::create([
            'id_berita' => 'BRT-ALERT-001',
            'user_id' => $admin->id_user,
            'judul' => 'Agenda Kerja Bakti',
            'isi' => '<p>Isi berita.</p>',
            'tanggal_post' => now()->toDateString(),
        ]);

        // Public layout page
        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('reusable-toast-container')
            ->assertSee('reusable-confirm-modal');

        // Auth layout page
        $this->get(route('login'))
            ->assertStatus(200)
            ->assertSee('reusable-toast-container')
            ->assertSee('reusable-confirm-modal');

        // Admin news index uses reusable data-confirm
        $this->actingAs($admin)->get(route('admin.berita'))
            ->assertStatus(200)
            ->assertSee('reusable-toast-container')
            ->assertSee('reusable-confirm-modal')
            ->assertSee('data-confirm="Hapus berita', false);

        // Standalone print preview page
        $this->get(route('layanan.preview_template', 'sku'))
            ->assertStatus(200)
            ->assertSee('reusable-toast-container');
    }
}
