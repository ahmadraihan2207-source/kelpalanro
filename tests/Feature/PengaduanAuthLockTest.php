<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PengaduanAuthLockTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_locked_submit_button_on_pengaduan(): void
    {
        $response = $this->get(route('pengaduan'));

        $response->assertStatus(200);
        $response->assertSee('Kirim Laporan Pengaduan Terkunci (Masuk Akun Terlebih Dahulu)');
        $response->assertSee('disabled');
        $response->assertDontSee('<span>Kirim Laporan Pengaduan</span>', false);
    }

    public function test_guest_cannot_submit_complaint_without_login(): void
    {
        $response = $this->post(route('pengaduan.store'), [
            'nik' => '7311000000000101',
            'nama' => 'Pelapor Tamu',
            'no_hp' => '081234567890',
            'alamat' => 'Kelurahan Palanro',
            'kategori' => 'Lampu Jalan (PJU)',
            'judul' => 'Lampu Padam',
            'isi_pengaduan' => 'Lampu jalan padam di depan pos.',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('pengaduan', 0);
    }

    public function test_logged_in_user_sees_unlocked_submit_button_on_pengaduan(): void
    {
        $user = User::create([
            'id_user' => 'USR-PENGADUAN-001',
            'nama' => 'Warga Terdaftar',
            'email' => 'warga-pengaduan@example.com',
            'password' => Hash::make('password123'),
            'role' => 'warga',
        ]);

        \App\Models\Warga::create([
            'id_warga' => 'WRG-PENGADUAN-001',
            'user_id' => $user->id_user,
            'nik' => '7311000000000003',
            'nama' => 'Warga Terdaftar',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Barru',
            'tanggal_lahir' => '1995-01-01',
            'agama' => 'Islam',
            'pekerjaan' => 'Wiraswasta',
            'status_pernikahan' => 'jejaka',
            'status_verifikasi' => 'terverifikasi',
            'alamat' => 'Kelurahan Palanro',
            'no_hp' => '081234567890',
        ]);

        $response = $this->actingAs($user)->get(route('pengaduan'));

        $response->assertStatus(200);
        $response->assertSee('<span>Kirim Laporan Pengaduan</span>', false);
        $response->assertDontSee('Kirim Laporan Pengaduan Terkunci');
    }
}
