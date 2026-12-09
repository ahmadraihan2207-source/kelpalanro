<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PengaduanPrivacyTest extends TestCase
{
    use RefreshDatabase;

    private function createCitizenWithComplaint(
        string $userId,
        string $wargaId,
        string $nik,
        string $email,
        string $pengaduanId,
        string $judul,
        string $isi
    ): User {
        $user = User::create([
            'id_user' => $userId,
            'nama' => 'Warga ' . $userId,
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => 'warga',
        ]);

        Warga::create([
            'id_warga' => $wargaId,
            'user_id' => $user->id_user,
            'nik' => $nik,
            'nama' => 'WARGA ' . $userId,
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Barru',
            'tanggal_lahir' => '1995-01-01',
            'kewarganegaraan' => 'WNI',
            'pekerjaan' => 'Wiraswasta',
            'agama' => 'Islam',
            'alamat' => 'Kelurahan Palanro',
            'no_hp' => '081200000001',
            'status_pernikahan' => 'jejaka',
            'status_verifikasi' => 'terverifikasi',
        ]);

        Pengaduan::create([
            'id_pengaduan' => $pengaduanId,
            'warga_id' => $wargaId,
            'user_id' => $user->id_user,
            'kategori' => 'Lampu Jalan (PJU)',
            'judul' => $judul,
            'isi_pengaduan' => $isi,
            'status' => 'menunggu',
            'tanggal_pengaduan' => now()->toDateString(),
        ]);

        return $user;
    }

    public function test_guest_cannot_see_any_citizen_complaints_on_pengaduan_page(): void
    {
        $this->createCitizenWithComplaint(
            'USR-PRV-001',
            'WRG-PRV-001',
            '7311000000000101',
            'andi@example.com',
            'PGD-PRV-0001',
            'Lampu Jalan Padam Rahasia',
            'Isi pengaduan milik Andi yang tidak boleh dilihat tamu'
        );

        $response = $this->get(route('pengaduan'));

        $response->assertStatus(200);
        $response->assertDontSee('PGD-PRV-0001');
        $response->assertDontSee('Lampu Jalan Padam Rahasia');
        $response->assertDontSee('Isi pengaduan milik Andi yang tidak boleh dilihat tamu');
        $response->assertSee('Masuk untuk Melihat Laporan Anda');

        // Guest tracking by ticket ID should also not expose another person's report
        $trackResponse = $this->get(route('pengaduan', ['track' => 'PGD-PRV-0001']));
        $trackResponse->assertStatus(200);
        $trackResponse->assertDontSee('Lampu Jalan Padam Rahasia');
        $trackResponse->assertSee('Masuk Akun untuk Melihat Laporan');
    }

    public function test_logged_in_user_only_sees_their_own_complaints(): void
    {
        $andi = $this->createCitizenWithComplaint(
            'USR-PRV-001',
            'WRG-PRV-001',
            '7311000000000101',
            'andi@example.com',
            'PGD-PRV-0001',
            'Laporan Khusus Andi',
            'Keluhan pribadi Andi'
        );

        $this->createCitizenWithComplaint(
            'USR-PRV-002',
            'WRG-PRV-002',
            '7311000000000102',
            'budi@example.com',
            'PGD-PRV-0002',
            'Laporan Rahasia Budi',
            'Keluhan pribadi Budi yang tidak boleh dilihat Andi'
        );

        $response = $this->actingAs($andi)->get(route('pengaduan'));

        $response->assertStatus(200);
        $response->assertSee('PGD-PRV-0001');
        $response->assertSee('Laporan Khusus Andi');
        $response->assertDontSee('PGD-PRV-0002');
        $response->assertDontSee('Laporan Rahasia Budi');
        $response->assertDontSee('Keluhan pribadi Budi yang tidak boleh dilihat Andi');

        // Logged-in user tracking another user's ticket ID should also not leak it
        $trackOther = $this->actingAs($andi)->get(route('pengaduan', ['track' => 'PGD-PRV-0002']));
        $trackOther->assertStatus(200);
        $trackOther->assertDontSee('Laporan Rahasia Budi');
        $trackOther->assertSee('Pengaduan Tidak Ditemukan');
    }
}
