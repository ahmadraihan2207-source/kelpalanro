<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Warga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WargaVerificationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_still_sees_layanan_and_pengaduan_menus_in_navbar(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Layanan Surat');
        $response->assertSee('Pengaduan Warga');
    }

    public function test_unverified_warga_cannot_see_or_access_services_until_admin_verifies(): void
    {
        $user = User::create([
            'id_user' => 'USR-VERIFY-001',
            'nama' => 'Warga Baru',
            'email' => 'wargabaru@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'warga',
        ]);

        $warga = Warga::create([
            'id_warga' => 'WRG-VERIFY-001',
            'user_id' => $user->id_user,
            'nik' => '7311050101000099',
            'nama' => 'Warga Baru',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Barru',
            'tanggal_lahir' => '2000-01-01',
            'agama' => 'Islam',
            'pekerjaan' => 'Wiraswasta',
            'status_pernikahan' => 'jejaka',
            'status_verifikasi' => 'belum_lengkap',
            'alamat' => 'Kelurahan Palanro',
            'no_hp' => '081234567890',
        ]);

        // Unverified warga does not see Layanan Surat & Pengaduan Warga in navbar or profile
        $profileRes = $this->actingAs($user)->get(route('profile'));
        $profileRes->assertStatus(200);
        $profileRes->assertDontSee(route('layanan'));
        $profileRes->assertDontSee(route('pengaduan'));
        $profileRes->assertSee('Biodata Belum Lengkap');

        // Direct access to layanan & pengaduan redirects to profile
        $this->actingAs($user)->get(route('layanan'))->assertRedirect(route('profile'));
        $this->actingAs($user)->get(route('pengaduan'))->assertRedirect(route('profile'));

        // Warga completes biodata -> status becomes menunggu
        $updateRes = $this->actingAs($user)->put(route('profile.update'), [
            'nama' => 'Warga Baru Lengkap',
            'email' => 'wargabaru@example.com',
            'nik' => '7311050101000099',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Barru',
            'tanggal_lahir' => '2000-01-01',
            'kewarganegaraan' => 'WNI',
            'agama' => 'Islam',
            'pekerjaan' => 'Nelayan',
            'alamat' => 'Lingkungan Palanro Utara RT 01',
            'no_hp' => '081234567890',
            'status_pernikahan' => 'jejaka',
        ]);
        $updateRes->assertRedirect(route('profile'));

        $warga->refresh();
        $this->assertSame('menunggu', $warga->status_verifikasi);
        $this->assertNotNull($warga->biodata_lengkap_at);

        // Still blocked while menunggu
        $this->actingAs($user)->get(route('layanan'))->assertRedirect(route('profile'));

        // Admin approves verification
        $admin = User::create([
            'id_user' => 'USR-ADMIN-VERIFY',
            'nama' => 'Admin Lurah',
            'email' => 'adminverify@example.com',
            'password' => Hash::make('Admin123!'),
            'role' => 'admin',
        ]);

        $verifyRes = $this->actingAs($admin)->post(route('admin.warga.verify', $warga->id_warga), [
            'action' => 'approve',
        ]);
        $verifyRes->assertRedirect(route('admin.warga'));

        $warga->refresh();
        $this->assertSame('terverifikasi', $warga->status_verifikasi);
        $this->assertNotNull($warga->verified_at);

        // Now verified warga can see menus and access Layanan Surat & Pengaduan
        $verifiedProfile = $this->actingAs($user->fresh())->get(route('profile'));
        $verifiedProfile->assertStatus(200);
        $verifiedProfile->assertSee(route('layanan'));
        $verifiedProfile->assertSee(route('pengaduan'));

        $this->actingAs($user->fresh())->get(route('layanan'))->assertStatus(200);
        $this->actingAs($user->fresh())->get(route('pengaduan'))->assertStatus(200);
    }
}
