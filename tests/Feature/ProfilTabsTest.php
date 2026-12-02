<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class ProfilTabsTest extends TestCase
{
    public function test_admin_can_update_wilayah(): void
    {
        $admin = User::factory()->make([
            'id_user' => 'ADM-TEST-003',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->post('/admin/profil-kelurahan/wilayah', [
            'judul' => 'Karakteristik & Potensi 4 Lingkungan',
            'deskripsi' => 'Deskripsi wilayah yang baru.',
            'lingkungan_1_nama' => 'Palanro Utara Bahari',
            'lingkungan_1_sub' => 'Sentra Nelayan Bahari',
            'lingkungan_1_deskripsi' => 'Deskripsi Palanro Utara baru.',
            'lingkungan_2_nama' => 'Palanro Selatan Dagang',
            'lingkungan_2_sub' => 'Sentra UMKM Pasar',
            'lingkungan_2_deskripsi' => 'Deskripsi Palanro Selatan baru.',
            'lingkungan_3_nama' => 'Pekkae Perlintasan',
            'lingkungan_3_sub' => 'Trans-Sulawesi Utama',
            'lingkungan_3_deskripsi' => 'Deskripsi Pekkae baru.',
            'lingkungan_4_nama' => 'Madello Agrikultur',
            'lingkungan_4_sub' => 'Hamparan Sawah Produktif',
            'lingkungan_4_deskripsi' => 'Deskripsi Madello baru.',
        ]);

        $response->assertRedirect('/admin/profil-kelurahan?tab=tab-wilayah');
        $response->assertSessionHas('success');
    }

    public function test_public_profil_page_renders_successfully(): void
    {
        $response = $this->get('/profil-kelurahan');
        $response->assertStatus(200);
        $response->assertSee('Amanat Sambutan');
        $response->assertDontSee('3 Pilar Prioritas');
        $response->assertDontSee('Maklumat Bebas Pungli');
        $response->assertSee('4 Lingkungan Palanro');
    }

    public function test_admin_can_update_lurah_digital_signature(): void
    {
        $admin = User::factory()->make([
            'id_user' => 'ADM-TEST-004',
            'role' => 'admin',
        ]);

        // 1x1 transparent PNG data url
        $fakeSignature = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=';

        $response = $this->actingAs($admin)->postJson('/admin/profil-kelurahan/signature', [
            'target' => 'lurah',
            'signature_data' => $fakeSignature,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $struktur = (new \App\Http\Controllers\AdminController)->getStrukturData();
        $this->assertNotEmpty($struktur['lurah']['signature']);
        $this->assertStringContainsString('ttd_lurah', $struktur['lurah']['signature']);
    }
}
