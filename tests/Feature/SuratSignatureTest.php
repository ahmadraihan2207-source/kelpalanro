<?php

namespace Tests\Feature;

use App\Models\PengajuanSurat;
use App\Models\Warga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuratSignatureTest extends TestCase
{
    use RefreshDatabase;

    private ?string $originalStrukturJson = null;

    protected function setUp(): void
    {
        parent::setUp();

        $path = storage_path('app/struktur_organisasi.json');
        if (file_exists($path)) {
            $this->originalStrukturJson = file_get_contents($path) ?: null;
        }
    }

    protected function tearDown(): void
    {
        $path = storage_path('app/struktur_organisasi.json');
        if ($this->originalStrukturJson !== null) {
            file_put_contents($path, $this->originalStrukturJson);
        }

        parent::tearDown();
    }

    public function test_letters_signed_by_lurah_and_kasi_render_their_respective_digital_signatures(): void
    {
        $path = storage_path('app/struktur_organisasi.json');
        $struktur = file_exists($path) ? (json_decode(file_get_contents($path), true) ?? []) : [];

        $struktur['lurah']['signature'] = '/storage/ttd/ttd_lurah_test_custom.png';
        $struktur['seksi'][0]['kasi']['signature'] = '/storage/ttd/ttd_kasi_test_custom.png';
        file_put_contents($path, json_encode($struktur, JSON_PRETTY_PRINT));

        $warga = Warga::create([
            'id_warga' => 'WRG-SIG-001',
            'nik' => '7311000000000901',
            'nama' => 'WARGA TEST TTD',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Barru',
            'tanggal_lahir' => '1993-02-12',
            'kewarganegaraan' => 'WNI',
            'pekerjaan' => 'Pedagang',
            'agama' => 'Islam',
            'alamat' => 'Kelurahan Palanro',
            'no_hp' => '081234569999',
            'status_pernikahan' => 'jejaka',
        ]);

        // 1. SKU Offline (signed by Lurah Palanro)
        $skuMeta = base64_encode(json_encode([
            'template' => 'sku',
            'sku' => [
                'subformat' => 'offline',
                'nama' => 'WARGA TEST TTD',
                'jenis_usaha' => 'Warung Kopi',
                'alamat_usaha' => 'Palanro',
            ],
        ]));
        PengajuanSurat::create([
            'id_pengajuan' => 'SRT-SIG-LURAH-SKU',
            'warga_id' => $warga->id_warga,
            'jenis_surat' => 'Surat Keterangan Usaha (SKU)',
            'keperluan' => "Usaha\n<!--FORM_DATA:{$skuMeta}-->",
            'status' => 'selesai',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        // 2. SKTM Pelajar (signed by Lurah Palanro)
        $sktmPelajarMeta = base64_encode(json_encode([
            'template' => 'sktm',
            'sktm' => [
                'subformat' => 'pelajar',
                'nama' => 'WARGA TEST TTD',
            ],
        ]));
        PengajuanSurat::create([
            'id_pengajuan' => 'SRT-SIG-LURAH-SKTM',
            'warga_id' => $warga->id_warga,
            'jenis_surat' => 'Surat Keterangan Tidak Mampu (SKTM)',
            'keperluan' => "Beasiswa\n<!--FORM_DATA:{$sktmPelajarMeta}-->",
            'status' => 'selesai',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        // 3. Rekomendasi (signed by Lurah Palanro)
        $rekomMeta = base64_encode(json_encode([
            'template' => 'rekomendasi',
            'rekomendasi' => [
                'nama_ketua' => 'WARGA TEST TTD',
                'kegiatan' => 'Turnamen Futsal',
            ],
        ]));
        PengajuanSurat::create([
            'id_pengajuan' => 'SRT-SIG-LURAH-REKOM',
            'warga_id' => $warga->id_warga,
            'jenis_surat' => 'Surat Rekomendasi Kegiatan',
            'keperluan' => "Kegiatan\n<!--FORM_DATA:{$rekomMeta}-->",
            'status' => 'selesai',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        // 4. Tidak Berada Di Tempat (signed by Lurah Palanro)
        $tdkBeradaMeta = base64_encode(json_encode([
            'template' => 'tidak_berada',
            'tidak_berada' => [
                'nama' => 'WARGA TEST TTD',
            ],
        ]));
        PengajuanSurat::create([
            'id_pengajuan' => 'SRT-SIG-LURAH-TDB',
            'warga_id' => $warga->id_warga,
            'jenis_surat' => 'Surat Keterangan Tidak Berada Di Tempat',
            'keperluan' => "Keterangan\n<!--FORM_DATA:{$tdkBeradaMeta}-->",
            'status' => 'selesai',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        // 5. N1 (signed by Kasi Pemerintahan / Kasi Tata Pemerintahan)
        PengajuanSurat::create([
            'id_pengajuan' => 'SRT-SIG-KASI-N1',
            'warga_id' => $warga->id_warga,
            'jenis_surat' => 'Surat Pengantar Nikah (Model N1)',
            'keperluan' => 'Nikah',
            'status' => 'selesai',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        // 6. Kematian (signed by Kasi Tata Pemerintahan)
        $kematianMeta = base64_encode(json_encode([
            'template' => 'kematian',
            'kematian' => ['nama_almarhum' => 'ALMARHUM TEST'],
        ]));
        PengajuanSurat::create([
            'id_pengajuan' => 'SRT-SIG-KASI-KMT',
            'warga_id' => $warga->id_warga,
            'jenis_surat' => 'Surat Keterangan Kematian',
            'keperluan' => "Kematian\n<!--FORM_DATA:{$kematianMeta}-->",
            'status' => 'selesai',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        $admin = \App\Models\User::factory()->make([
            'id_user' => 'ADM-SIG-01',
            'role' => 'admin',
        ]);

        // Verify Lurah-signed letters render Lurah's signature image (and NOT Kasi's)
        foreach (['SRT-SIG-LURAH-SKU', 'SRT-SIG-LURAH-SKTM', 'SRT-SIG-LURAH-REKOM', 'SRT-SIG-LURAH-TDB'] as $id) {
            $res = $this->actingAs($admin)->get(route('layanan.cetak', $id));
            $res->assertStatus(200);
            $res->assertSee('/storage/ttd/ttd_lurah_test_custom.png');
            $res->assertDontSee('/storage/ttd/ttd_kasi_test_custom.png');
        }

        // Verify Kasi-signed letters render Kasi's signature image (and NOT Lurah's)
        foreach (['SRT-SIG-KASI-N1', 'SRT-SIG-KASI-KMT'] as $id) {
            $res = $this->actingAs($admin)->get(route('layanan.cetak', $id));
            $res->assertStatus(200);
            $res->assertSee('/storage/ttd/ttd_kasi_test_custom.png');
            $res->assertDontSee('/storage/ttd/ttd_lurah_test_custom.png');
        }
    }
}
