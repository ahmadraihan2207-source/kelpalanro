<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSuratPreviewFormatTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_surat_page_lists_all_letter_preview_formats(): void
    {
        $admin = User::create([
            'id_user' => 'USR-ADMIN-PRV-001',
            'nama' => 'Admin Kelurahan',
            'email' => 'admin-preview@example.com',
            'password' => Hash::make('Palanro#2026'),
            'role' => 'admin',
        ]);

        $suratResponse = $this->actingAs($admin)->get(route('admin.surat'));
        $suratResponse->assertStatus(200);
        $suratResponse->assertDontSee('Pratinjau Format:');

        $response = $this->actingAs($admin)->get(route('admin.pengaturan'));
        $response->assertStatus(200);

        $expectedLinks = [
            route('layanan.preview_template', 'n1'),
            route('layanan.preview_template', 'n2'),
            route('layanan.preview_template', 'n4'),
            route('layanan.preview_template', 'n5'),
            route('layanan.preview_template', 'catin'),
            route('layanan.preview_template', 'sku') . '?sub=offline',
            route('layanan.preview_template', 'sku') . '?sub=online',
            route('layanan.preview_template', 'sktm') . '?sub=bpjs',
            route('layanan.preview_template', 'sktm') . '?sub=pelajar',
            route('layanan.preview_template', 'sktm') . '?sub=umum',
            route('layanan.preview_template', 'kematian'),
            route('layanan.preview_template', 'hilang'),
            route('layanan.preview_template', 'tidak_berada'),
            route('layanan.preview_template', 'rekomendasi'),
            route('layanan.preview_template', 'pekerjaan'),
        ];

        foreach ($expectedLinks as $link) {
            $response->assertSee($link, false);
        }

        $response->assertSee('Ket. Kematian');
        $response->assertSee('Pengantar Hilang');
        $response->assertSee('Tidak Berada di Tempat');
        $response->assertSee('Rekomendasi');
        $response->assertSee('Ket. Pekerjaan');
    }

    public function test_all_letter_preview_template_routes_render_successfully(): void
    {
        $previewTargets = [
            ['n1', []],
            ['n2', []],
            ['n4', []],
            ['n5', []],
            ['catin', []],
            ['sku', ['sub' => 'offline']],
            ['sku', ['sub' => 'online']],
            ['sktm', ['sub' => 'bpjs']],
            ['sktm', ['sub' => 'pelajar']],
            ['sktm', ['sub' => 'umum']],
            ['kematian', []],
            ['hilang', []],
            ['tidak_berada', []],
            ['rekomendasi', []],
            ['pekerjaan', []],
        ];

        foreach ($previewTargets as [$slug, $query]) {
            $url = route('layanan.preview_template', $slug);
            if ($query !== []) {
                $url .= '?' . http_build_query($query);
            }

            $response = $this->get($url);
            $response->assertStatus(200);
        }
    }
}
