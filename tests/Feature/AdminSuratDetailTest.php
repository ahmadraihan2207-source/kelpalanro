<?php

namespace Tests\Feature;

use App\Models\PengajuanSurat;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSuratDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_sku_offline_and_online_detail_pages_without_undefined_variable(): void
    {
        $admin = User::create([
            'id_user' => 'USR-ADM-SKU-001',
            'nama' => 'Admin Kelurahan',
            'email' => 'admin-sku@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $warga = Warga::create([
            'id_warga' => 'WRG-SKU-001',
            'nik' => '7311000000000501',
            'nama' => 'WARGA SKU TEST',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Barru',
            'tanggal_lahir' => '1992-04-10',
            'kewarganegaraan' => 'WNI',
            'pekerjaan' => 'Wiraswasta',
            'agama' => 'Islam',
            'alamat' => 'Kelurahan Palanro',
            'no_hp' => '081234560001',
            'status_pernikahan' => 'jejaka',
        ]);

        $metaOffline = base64_encode(json_encode([
            'template' => 'sku',
            'sku' => [
                'subformat' => 'offline',
                'nama' => 'WARGA SKU TEST',
                'jenis_usaha' => 'Warung Sembako',
                'alamat_usaha' => 'Jl. Veteran Palanro',
            ],
        ]));

        PengajuanSurat::create([
            'id_pengajuan' => 'SRT-SKU-OFF-001',
            'warga_id' => $warga->id_warga,
            'jenis_surat' => 'Surat Keterangan Usaha (SKU)',
            'keperluan' => "Kelengkapan Usaha\n<!--FORM_DATA:{$metaOffline}-->",
            'status' => 'selesai',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        $metaOnline = base64_encode(json_encode([
            'template' => 'sku',
            'sku' => [
                'subformat' => 'online',
                'nama' => 'WARGA SKU TEST',
                'nama_usaha' => 'Toko Palanro Jaya',
                'alamat_usaha' => 'Jl. Veteran Palanro',
            ],
        ]));

        PengajuanSurat::create([
            'id_pengajuan' => 'SRT-SKU-ONL-001',
            'warga_id' => $warga->id_warga,
            'jenis_surat' => 'Surat Keterangan Usaha (SKU)',
            'keperluan' => "NIB OSS\n<!--FORM_DATA:{$metaOnline}-->",
            'status' => 'selesai',
            'tanggal_pengajuan' => now()->toDateString(),
        ]);

        $resOffline = $this->actingAs($admin)->get(route('admin.surat.detail', 'SRT-SKU-OFF-001'));
        $resOffline->assertStatus(200);
        $resOffline->assertSee('Cetak Format Offline');
        $resOffline->assertSee(route('layanan.cetak', 'SRT-SKU-OFF-001'));

        $resOnline = $this->actingAs($admin)->get(route('admin.surat.detail', 'SRT-SKU-ONL-001'));
        $resOnline->assertStatus(200);
        $resOnline->assertSee('Cetak Format OSS (NIB)');
        $resOnline->assertSee(route('layanan.cetak', 'SRT-SKU-ONL-001'));
    }
}
