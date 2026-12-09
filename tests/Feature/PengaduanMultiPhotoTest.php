<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengaduanMultiPhotoTest extends TestCase
{
    use RefreshDatabase;

    private function createVerifiedWarga(): array
    {
        $user = User::factory()->create([
            'id_user' => 'USR-MP-001',
            'role' => 'warga',
            'password' => Hash::make('Palanro#2026'),
        ]);

        $warga = Warga::create([
            'id_warga' => 'WRG-MP-001',
            'user_id' => $user->id_user,
            'nik' => '7311000000000777',
            'nama' => $user->nama,
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Barru',
            'tanggal_lahir' => '1998-01-01',
            'kewarganegaraan' => 'WNI',
            'pekerjaan' => 'Wiraswasta',
            'agama' => 'Islam',
            'alamat' => 'Kelurahan Palanro',
            'no_hp' => '081234567890',
            'status_pernikahan' => 'jejaka',
            'status_verifikasi' => 'terverifikasi',
        ]);

        return [$user, $warga];
    }

    public function test_warga_can_upload_multiple_complaint_photos(): void
    {
        Storage::fake('public');
        [$user, $warga] = $this->createVerifiedWarga();

        $response = $this->actingAs($user)->post(route('pengaduan.store'), [
            'nik' => $warga->nik,
            'nama' => $warga->nama,
            'no_hp' => $warga->no_hp,
            'alamat' => $warga->alamat,
            'kategori' => 'Jalan & Drainase',
            'judul' => 'Jalan Berlubang dan Tergenang',
            'isi_pengaduan' => 'Terdapat beberapa titik lubang di jalan utama.',
            'foto' => [
                UploadedFile::fake()->image('bukti1.jpg'),
                UploadedFile::fake()->image('bukti2.png'),
                UploadedFile::fake()->image('bukti3.jpg'),
            ],
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $pengaduan = Pengaduan::firstOrFail();
        $this->assertNotNull($pengaduan->foto);
        $this->assertCount(3, $pengaduan->all_fotos);

        foreach ($pengaduan->all_fotos as $path) {
            Storage::disk('public')->assertExists($path);
        }
    }

    public function test_upload_rejects_more_than_five_photos(): void
    {
        Storage::fake('public');
        [$user, $warga] = $this->createVerifiedWarga();

        $files = [];
        for ($i = 1; $i <= 6; $i++) {
            $files[] = UploadedFile::fake()->image("bukti{$i}.jpg");
        }

        $response = $this->actingAs($user)->post(route('pengaduan.store'), [
            'nik' => $warga->nik,
            'nama' => $warga->nama,
            'no_hp' => $warga->no_hp,
            'alamat' => $warga->alamat,
            'kategori' => 'Jalan & Drainase',
            'judul' => 'Terlalu Banyak Foto',
            'isi_pengaduan' => 'Menguji batas maksimal 5 foto.',
            'foto' => $files,
        ]);

        $response->assertSessionHasErrors('foto');
    }
}
