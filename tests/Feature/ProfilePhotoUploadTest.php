<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilePhotoUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_upload_profile_photo(): void
    {
        $response = $this->post('/profil-saya/foto', [
            'foto_profil' => UploadedFile::fake()->image('avatar.jpg'),
        ]);

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_upload_and_delete_profile_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'id_user' => 'USR-FOTO-001',
            'role' => 'warga',
        ]);

        $file = UploadedFile::fake()->image('avatar.jpg', 300, 300);

        $uploadResponse = $this->actingAs($user)->post('/profil-saya/foto', [
            'foto_profil' => $file,
        ]);

        $uploadResponse->assertRedirect('/profil-saya');
        $uploadResponse->assertSessionHas('success');

        $user->refresh();
        $this->assertNotNull($user->foto_profil);
        Storage::disk('public')->assertExists($user->foto_profil);

        $uploadedPath = $user->foto_profil;

        $deleteResponse = $this->actingAs($user)->delete('/profil-saya/foto');

        $deleteResponse->assertRedirect('/profil-saya');
        $deleteResponse->assertSessionHas('success');

        $user->refresh();
        $this->assertNull($user->foto_profil);
        Storage::disk('public')->assertMissing($uploadedPath);
    }

    public function test_upload_rejects_non_image_file(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'id_user' => 'USR-FOTO-002',
            'role' => 'warga',
        ]);

        $response = $this->actingAs($user)->post('/profil-saya/foto', [
            'foto_profil' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors('foto_profil');
    }
}
