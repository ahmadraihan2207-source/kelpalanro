<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterPasswordStrengthTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_page_displays_strong_password_requirement(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('Sandi 8 karakter yang kuat harus menggabungkan huruf kapital, huruf kecil, angka, dan simbol.');
    }

    public function test_citizen_registration_rejects_weak_passwords(): void
    {
        $weakPasswords = [
            'Ab1!',          // Kurang dari 8 karakter
            'palanro1!',     // Tidak ada huruf kapital
            'PALANRO1!',     // Tidak ada huruf kecil
            'Palanro!!',     // Tidak ada angka
            'Palanro12',     // Tidak ada simbol
            'Palanro 12',    // Spasi bukan simbol
        ];

        foreach ($weakPasswords as $index => $weakPassword) {
            $response = $this->from(route('register'))->post(route('register.post'), [
                'nik' => '731100000000020' . $index,
                'nama' => 'Warga Uji ' . $index,
                'email' => "weak{$index}@example.com",
                'no_hp' => '081234567890',
                'jenis_kelamin' => 'Laki-laki',
                'password' => $weakPassword,
                'password_confirmation' => $weakPassword,
            ]);

            $response->assertRedirect(route('register'));
            $response->assertSessionHasErrors('password');
        }

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('warga', 0);
    }

    public function test_citizen_registration_succeeds_with_strong_password(): void
    {
        $response = $this->post(route('register.post'), [
            'nik' => '7311000000000299',
            'nama' => 'Siti Nurhaliza',
            'email' => 'siti.daftar@example.com',
            'no_hp' => '081234567899',
            'jenis_kelamin' => 'Perempuan',
            'password' => 'Palanro#2026',
            'password_confirmation' => 'Palanro#2026',
        ]);

        $response->assertRedirect(route('profile'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'siti.daftar@example.com',
            'role' => 'warga',
        ]);
        $this->assertDatabaseHas('warga', [
            'nik' => '7311000000000299',
        ]);
    }
}
