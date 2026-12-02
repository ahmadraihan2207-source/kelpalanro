<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Warga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpClientRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ForgotPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_page_contains_forgot_password_link(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee(route('password.request'));
        $response->assertSee('Lupa kata sandi?');
    }

    public function test_forgot_password_rejects_unregistered_contact(): void
    {
        $response = $this->from(route('password.request'))->post(route('password.send'), [
            'otp_channel' => 'email',
            'contact' => 'tidakada@example.com',
        ]);

        $response->assertRedirect(route('password.request'));
        $response->assertSessionHasErrors('contact');
    }

    public function test_citizen_can_complete_full_forgot_password_flow_via_email(): void
    {
        $user = User::create([
            'id_user' => 'USR-RESET-001',
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('oldpassword123'),
            'role' => 'warga',
        ]);

        Warga::create([
            'id_warga' => 'WRG-7311000000000001',
            'user_id' => $user->id_user,
            'nik' => '7311000000000001',
            'nama' => 'BUDI SANTOSO',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Barru',
            'tanggal_lahir' => '1995-05-05',
            'kewarganegaraan' => 'WNI',
            'pekerjaan' => 'Wiraswasta',
            'agama' => 'Islam',
            'alamat' => 'Kelurahan Palanro',
            'no_hp' => '081234567890',
            'status_pernikahan' => 'jejaka',
        ]);

        $capturedOtp = null;
        Mail::shouldReceive('raw')
            ->once()
            ->withArgs(function (string $text, \Closure $callback) use (&$capturedOtp): bool {
                if (preg_match('/\b(\d{6})\b/', $text, $m)) {
                    $capturedOtp = $m[1];
                }

                return $capturedOtp !== null;
            });

        $sendResponse = $this->post(route('password.send'), [
            'otp_channel' => 'email',
            'contact' => 'budi@example.com',
        ]);

        $sendResponse->assertRedirect(route('password.otp'));
        $this->assertDatabaseHas('password_reset_tokens', ['email' => 'budi@example.com']);
        $this->assertNotNull($capturedOtp);

        // Wrong OTP should fail
        $badOtpResponse = $this->from(route('password.otp'))->post(route('password.otp.verify'), [
            'otp' => '000000',
        ]);
        if ($capturedOtp !== '000000') {
            $badOtpResponse->assertRedirect(route('password.otp'));
            $badOtpResponse->assertSessionHasErrors('otp');
        }

        // Valid OTP should redirect to reset password page
        $verifyResponse = $this->post(route('password.otp.verify'), [
            'otp' => $capturedOtp,
        ]);
        $verifyResponse->assertRedirect(route('password.reset'));

        // Reset password form updates password and clears token
        $resetResponse = $this->post(route('password.update'), [
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $resetResponse->assertRedirect(route('login'));
        $resetResponse->assertSessionHas('success');
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => 'budi@example.com']);

        $user->refresh();
        $this->assertTrue(Hash::check('newpassword123', $user->password));
    }

    public function test_citizen_can_request_otp_via_whatsapp_number_through_fonnte(): void
    {
        config(['services.fonnte.token' => 'test-fonnte-token']);

        Http::fake([
            'https://api.fonnte.com/send' => Http::response([
                'status' => true,
                'detail' => 'success! message in queue',
            ], 200),
        ]);

        $user = User::create([
            'id_user' => 'USR-RESET-002',
            'nama' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'password' => Hash::make('oldpassword123'),
            'role' => 'warga',
        ]);

        Warga::create([
            'id_warga' => 'WRG-7311000000000002',
            'user_id' => $user->id_user,
            'nik' => '7311000000000002',
            'nama' => 'SITI AMINAH',
            'jenis_kelamin' => 'Perempuan',
            'tempat_lahir' => 'Barru',
            'tanggal_lahir' => '1997-08-17',
            'kewarganegaraan' => 'WNI',
            'pekerjaan' => 'Ibu Rumah Tangga',
            'agama' => 'Islam',
            'alamat' => 'Kelurahan Palanro',
            'no_hp' => '085299887766',
            'status_pernikahan' => 'perawan',
        ]);

        $response = $this->post(route('password.send'), [
            'otp_channel' => 'whatsapp',
            'contact' => '+62 852-9988-7766',
        ]);

        $response->assertRedirect(route('password.otp'));
        $this->assertDatabaseHas('password_reset_tokens', ['email' => 'siti@example.com']);

        $sentOtp = null;
        Http::assertSent(function (HttpClientRequest $request) use (&$sentOtp): bool {
            $data = $request->data();
            $matches = $request->url() === 'https://api.fonnte.com/send'
                && $request->hasHeader('Authorization')
                && ($data['target'] ?? null) === '6285299887766';

            if ($matches && preg_match('/\*(\d{6})\*/', (string) ($data['message'] ?? ''), $m)) {
                $sentOtp = $m[1];
            }

            return $matches;
        });

        $this->assertNotNull($sentOtp);

        // Complete OTP verification and password update using OTP delivered via Fonnte
        $this->post(route('password.otp.verify'), ['otp' => $sentOtp])
            ->assertRedirect(route('password.reset'));

        $this->post(route('password.update'), [
            'password' => 'fonntepass123',
            'password_confirmation' => 'fonntepass123',
        ])->assertRedirect(route('login'));

        $user->refresh();
        $this->assertTrue(Hash::check('fonntepass123', $user->password));
    }

    public function test_forgot_password_handles_fonnte_failure_gracefully(): void
    {
        config(['services.fonnte.token' => 'test-fonnte-token']);

        Http::fake([
            'https://api.fonnte.com/send' => Http::response([
                'status' => false,
                'reason' => 'device disconnected',
            ], 200),
        ]);

        $user = User::create([
            'id_user' => 'USR-RESET-003',
            'nama' => 'Rahmat Hidayat',
            'email' => 'rahmat@example.com',
            'password' => Hash::make('oldpassword123'),
            'role' => 'warga',
        ]);

        Warga::create([
            'id_warga' => 'WRG-7311000000000003',
            'user_id' => $user->id_user,
            'nik' => '7311000000000003',
            'nama' => 'RAHMAT HIDAYAT',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Barru',
            'tanggal_lahir' => '1994-03-11',
            'kewarganegaraan' => 'WNI',
            'pekerjaan' => 'Petani',
            'agama' => 'Islam',
            'alamat' => 'Kelurahan Palanro',
            'no_hp' => '081344556677',
            'status_pernikahan' => 'jejaka',
        ]);

        $response = $this->from(route('password.request'))->post(route('password.send'), [
            'otp_channel' => 'whatsapp',
            'contact' => '081344556677',
        ]);

        $response->assertRedirect(route('password.request'));
        $response->assertSessionHasErrors('contact');
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => 'rahmat@example.com']);
    }

    public function test_reset_password_page_cannot_be_accessed_without_otp_verification(): void
    {
        $response = $this->get(route('password.reset'));

        $response->assertRedirect(route('password.request'));
    }
}
