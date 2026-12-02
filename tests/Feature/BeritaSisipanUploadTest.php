<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BeritaSisipanUploadTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'id_user' => 'USR-ADM-BRT-001',
            'nama' => 'Admin Berita',
            'email' => 'admin-berita@example.com',
            'password' => Hash::make('Palanro#2026'),
            'role' => 'admin',
        ]);
    }

    public function test_guest_and_citizen_cannot_upload_berita_sisipan(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->image('kegiatan.jpg');

        $guestResponse = $this->postJson(route('admin.berita.upload_sisipan'), [
            'image' => $file,
        ]);
        $guestResponse->assertStatus(401);

        $citizen = User::create([
            'id_user' => 'USR-WRG-BRT-001',
            'nama' => 'Warga Biasa',
            'email' => 'warga-berita@example.com',
            'password' => Hash::make('Palanro#2026'),
            'role' => 'warga',
        ]);

        $citizenResponse = $this->actingAs($citizen)->postJson(route('admin.berita.upload_sisipan'), [
            'image' => $file,
        ]);
        $citizenResponse->assertStatus(403);
        $this->assertEmpty(Storage::disk('public')->allFiles('berita/sisipan'));
    }

    public function test_admin_can_upload_berita_sisipan_image(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $file = UploadedFile::fake()->image('dokumentasi.png', 800, 600);

        $response = $this->actingAs($admin)->postJson(route('admin.berita.upload_sisipan'), [
            'image' => $file,
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['url', 'path']);

        $path = $response->json('path');
        $this->assertStringStartsWith('berita/sisipan/', $path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_admin_upload_sisipan_rejects_non_image_file(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $pdf = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');

        $response = $this->actingAs($admin)->postJson(route('admin.berita.upload_sisipan'), [
            'image' => $pdf,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('image');
    }

    public function test_berita_edit_and_create_pages_use_upload_modal_instead_of_url_prompt(): void
    {
        $admin = $this->createAdmin();

        $berita = Berita::create([
            'id_berita' => 'BRT-20261127-TEST1',
            'user_id' => $admin->id_user,
            'judul' => 'Rabu Bersih Kelurahan Palanro',
            'isi' => '<p>Kegiatan bersih lingkungan.</p>',
            'tanggal_post' => now()->toDateString(),
        ]);

        $editResponse = $this->actingAs($admin)->get(route('admin.berita.edit', $berita->id_berita));
        $editResponse->assertStatus(200);
        $editResponse->assertSee('openSisipanUploadModal()');
        $editResponse->assertSee(route('admin.berita.upload_sisipan'));
        $editResponse->assertDontSee('Masukkan alamat URL gambar sisipan');

        $createResponse = $this->actingAs($admin)->get(route('admin.berita.create'));
        $createResponse->assertStatus(200);
        $createResponse->assertSee('openSisipanUploadModal()');
        $createResponse->assertSee(route('admin.berita.upload_sisipan'));
        $createResponse->assertDontSee('Masukkan alamat URL gambar sisipan');
    }
}
