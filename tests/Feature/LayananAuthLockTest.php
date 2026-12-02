<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LayananAuthLockTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_locked_submit_button_on_layanan_mandiri(): void
    {
        $response = $this->get(route('layanan'));

        $response->assertStatus(200);
        $response->assertSee('Kirim Permohonan Surat Terkunci (Masuk Akun Terlebih Dahulu)');
        $response->assertSee('disabled');
        $response->assertDontSee('Kirim Permohonan Surat Resmi Kelurahan');
    }

    public function test_guest_cannot_submit_letter_request_without_login(): void
    {
        $response = $this->post(route('layanan.store'), [
            'template_slug' => 'n1',
            'jenis_surat' => 'Surat Pengantar Nikah (Model N1)',
            'no_hp' => '081234567890',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('pengajuan_surat', 0);
    }

    public function test_logged_in_user_sees_unlocked_submit_button_on_layanan_mandiri(): void
    {
        $user = User::create([
            'id_user' => 'USR-LAYANAN-001',
            'nama' => 'Warga Terdaftar',
            'email' => 'warga-layanan@example.com',
            'password' => Hash::make('password123'),
            'role' => 'warga',
        ]);

        \App\Models\Warga::create([
            'id_warga' => 'WRG-LAYANAN-001',
            'user_id' => $user->id_user,
            'nik' => '7311000000000001',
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

        $response = $this->actingAs($user)->get(route('layanan'));

        $response->assertStatus(200);
        $response->assertSee('Kirim Permohonan Surat Resmi Kelurahan');
        $response->assertDontSee('Kirim Permohonan Surat Terkunci');
    }

    public function test_model_n2_requires_all_four_starred_attachment_files(): void
    {
        Storage::fake('local');

        $user = User::create([
            'id_user' => 'USR-LAYANAN-N2-001',
            'nama' => 'Warga N2',
            'email' => 'warga-n2@example.com',
            'password' => Hash::make('password123'),
            'role' => 'warga',
        ]);

        \App\Models\Warga::create([
            'id_warga' => 'WRG-LAYANAN-N2-001',
            'user_id' => $user->id_user,
            'nik' => '7311000000000002',
            'nama' => 'Warga N2',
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

        $basePayload = [
            'template_slug' => 'n2',
            'jenis_surat' => 'Formulir Permohonan Kehendak Nikah (Model N2)',
            'no_hp' => '081234567890',
            'nama_suami' => 'Budi Santoso',
            'nik_suami' => '7311000000000101',
            'tempat_lahir_suami' => 'Barru',
            'tanggal_lahir_suami' => '1995-01-01',
            'pekerjaan_suami' => 'Wiraswasta',
            'alamat_suami' => 'Kelurahan Palanro',
            'nama_istri' => 'Siti Aminah',
            'nik_istri' => '7311000000000102',
            'tempat_lahir_istri' => 'Barru',
            'tanggal_lahir_istri' => '1997-02-02',
            'pekerjaan_istri' => 'Guru',
            'alamat_istri' => 'Kelurahan Palanro',
            'hari_tgl_akad' => 'Sabtu, 20 Desember 2026',
            'tempat_akad' => 'KUA Mallusetasi',
        ];

        $missingFilesRes = $this->actingAs($user)->post(route('layanan.store'), $basePayload);
        $missingFilesRes->assertSessionHasErrors([
            'berkas_akta_kelahiran',
            'berkas_pas_foto',
            'berkas_persetujuan_catin',
            'berkas_pengantar_kelurahan',
        ]);

        $completeRes = $this->actingAs($user)->post(route('layanan.store'), array_merge($basePayload, [
            'berkas_akta_kelahiran' => UploadedFile::fake()->create('akta.pdf', 100, 'application/pdf'),
            'berkas_pas_foto' => UploadedFile::fake()->image('foto.jpg'),
            'berkas_persetujuan_catin' => UploadedFile::fake()->create('n4.pdf', 100, 'application/pdf'),
            'berkas_pengantar_kelurahan' => UploadedFile::fake()->create('n1.pdf', 100, 'application/pdf'),
        ]));

        $completeRes->assertSessionHasNoErrors();
        $completeRes->assertRedirect();
        $this->assertDatabaseCount('pengajuan_surat', 1);
    }

    public function test_citizen_personal_data_cannot_be_overridden_on_letter_submission(): void
    {
        $user = User::create([
            'id_user' => 'USR-LOCK-PERSONAL-01',
            'nama' => 'Budi Asli',
            'email' => 'budi.asli@example.com',
            'password' => Hash::make('password123'),
            'role' => 'warga',
        ]);

        $warga = \App\Models\Warga::create([
            'id_warga' => 'WRG-LOCK-PERSONAL-01',
            'user_id' => $user->id_user,
            'nik' => '7311000000000777',
            'nama' => 'Budi Asli',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Barru',
            'tanggal_lahir' => '1990-05-15',
            'agama' => 'Islam',
            'pekerjaan' => 'Petani',
            'status_pernikahan' => 'jejaka',
            'status_verifikasi' => 'terverifikasi',
            'alamat' => 'Jl. Asli Palanro',
            'no_hp' => '081234567777',
        ]);

        $pageRes = $this->actingAs($user)->get(route('layanan'));
        $pageRes->assertStatus(200);
        $pageRes->assertSee('__LOCKED_PERSONAL_DATA__');

        $postRes = $this->actingAs($user)->post(route('layanan.store'), [
            'template_slug' => 'hilang',
            'jenis_surat' => 'Surat Keterangan Hilang',
            'nama' => 'Nama Palsu',
            'nik' => '9999999999999999',
            'tempat_lahir' => 'Kota Palsu',
            'tanggal_lahir' => '2005-01-01',
            'jenis_kelamin' => 'Perempuan',
            'alamat' => 'Alamat Palsu',
            'no_hp' => '089999999999',
            'barang_hilang' => '1 (satu) buah KTP',
            'lokasi_kehilangan' => 'Pasar Palanro',
        ]);

        $postRes->assertSessionHasNoErrors();
        $postRes->assertRedirect();

        $warga->refresh();
        $user->refresh();
        $this->assertSame('Budi Asli', $warga->nama);
        $this->assertSame('Budi Asli', $user->nama);
        $this->assertSame('7311000000000777', $warga->nik);
        $this->assertSame('Jl. Asli Palanro', $warga->alamat);
        $this->assertSame('081234567777', $warga->no_hp);
    }
}
