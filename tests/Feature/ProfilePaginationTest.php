<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\PengajuanSurat;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfilePaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_history_tabs_paginate_at_five_items_per_page(): void
    {
        $user = User::factory()->create([
            'id_user' => 'USR-PAGE-001',
            'role' => 'warga',
            'password' => Hash::make('Secret#2026'),
        ]);

        $warga = Warga::create([
            'id_warga' => 'WRG-PAGE-001',
            'user_id' => $user->id_user,
            'nik' => '7311000000000901',
            'nama' => $user->nama,
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Barru',
            'tanggal_lahir' => '2000-01-01',
            'kewarganegaraan' => 'WNI',
            'pekerjaan' => 'Wiraswasta',
            'agama' => 'Islam',
            'alamat' => 'Palanro',
            'no_hp' => '081234567890',
            'status_pernikahan' => 'jejaka',
            'status_verifikasi' => 'terverifikasi',
        ]);

        for ($i = 1; $i <= 7; $i++) {
            PengajuanSurat::create([
                'id_pengajuan' => sprintf('SRT-PAGE-%03d', $i),
                'user_id' => $user->id_user,
                'warga_id' => $warga->id_warga,
                'jenis_surat' => 'Surat Keterangan Usaha #' . $i,
                'keperluan' => 'Keperluan uji #' . $i,
                'status' => 'menunggu',
                'tanggal_pengajuan' => now()->subDays(7 - $i)->toDateString(),
            ]);

            Pengaduan::create([
                'id_pengaduan' => sprintf('ADU-PAGE-%03d', $i),
                'user_id' => $user->id_user,
                'warga_id' => $warga->id_warga,
                'judul' => 'Aduan Uji #' . $i,
                'kategori' => 'Infrastruktur',
                'isi_pengaduan' => 'Isi aduan uji #' . $i,
                'status' => 'menunggu',
                'tanggal_pengaduan' => now()->subDays(7 - $i)->toDateString(),
            ]);
        }

        $pageOne = $this->actingAs($user)->get(route('profile'));
        $pageOne->assertStatus(200);
        $pageOne->assertViewHas('riwayatSurat', fn ($paginator) => $paginator->total() === 7 && $paginator->count() === 5);
        $pageOne->assertViewHas('riwayatPengaduan', fn ($paginator) => $paginator->total() === 7 && $paginator->count() === 5);

        $pageTwo = $this->actingAs($user)->get(route('profile', ['surat_page' => 2, 'aduan_page' => 2]));
        $pageTwo->assertStatus(200);
        $pageTwo->assertViewHas('riwayatSurat', fn ($paginator) => $paginator->total() === 7 && $paginator->count() === 2);
        $pageTwo->assertViewHas('riwayatPengaduan', fn ($paginator) => $paginator->total() === 7 && $paginator->count() === 2);
    }
}
