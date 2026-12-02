<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfilePasswordTest extends TestCase
{
    public function test_guest_cannot_update_password(): void
    {
        $response = $this->put('/profil-saya/password', [
            'current_password' => 'oldpassword123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect('/login');
    }

    public function test_user_cannot_update_password_with_incorrect_current_password(): void
    {
        $user = User::factory()->make([
            'id_user' => 'USR-TEST-001',
            'password' => Hash::make('correctpassword123'),
        ]);

        $response = $this->actingAs($user)->put('/profil-saya/password', [
            'current_password' => 'wrongpassword123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertSessionHasErrors('current_password');
    }

    public function test_user_cannot_update_password_with_unconfirmed_password(): void
    {
        $user = User::factory()->make([
            'id_user' => 'USR-TEST-002',
            'password' => Hash::make('currentpassword123'),
        ]);

        $response = $this->actingAs($user)->put('/profil-saya/password', [
            'current_password' => 'currentpassword123',
            'password' => 'newpassword123',
            'password_confirmation' => 'differentpassword123',
        ]);

        $response->assertSessionHasErrors('password');
    }
}
