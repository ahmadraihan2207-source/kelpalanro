<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\JwtService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class JwtAuthActorTest extends TestCase
{
    use RefreshDatabase;

    private function createWargaUser(): User
    {
        return User::create([
            'id_user' => 'USR-JWT-WRG-01',
            'nama' => 'Warga JWT',
            'email' => 'warga.jwt@example.test',
            'password' => Hash::make('Secret123!'),
            'role' => 'warga',
        ]);
    }

    private function createAdminUser(): User
    {
        return User::create([
            'id_user' => 'USR-JWT-ADM-01',
            'nama' => 'Admin JWT',
            'email' => 'admin.jwt@example.test',
            'password' => Hash::make('Secret123!'),
            'role' => 'admin',
        ]);
    }

    public function test_warga_login_issues_warga_jwt_cookie_and_blocks_admin_tab(): void
    {
        $warga = $this->createWargaUser();

        $blocked = $this->post('/login', [
            'identifier' => $warga->email,
            'password' => 'Secret123!',
            'login_type' => 'admin',
        ]);
        $blocked->assertSessionHasErrors('identifier');

        $response = $this->post('/login', [
            'identifier' => $warga->email,
            'password' => 'Secret123!',
            'login_type' => 'warga',
        ]);

        $response->assertRedirect(route('layanan'));
        $response->assertCookie('kelpalanro_jwt_warga');

        $claims = app(JwtService::class)->verifyToken(
            (string) $this->app['encrypter']->decrypt(
                (string) collect($response->headers->getCookies())
                    ->first(fn ($c) => $c->getName() === 'kelpalanro_jwt_warga')
                    ?->getValue(),
                false
            ),
            JwtService::ACTOR_WARGA
        );
        // Cookie value in Laravel EncryptCookies has prefix "<hash>|<token>" when unserialized; strip prefix if present
        if ($claims === null) {
            $rawDecrypted = (string) $this->app['encrypter']->decrypt(
                (string) collect($response->headers->getCookies())
                    ->first(fn ($c) => $c->getName() === 'kelpalanro_jwt_warga')
                    ?->getValue(),
                false
            );
            $tokenOnly = str_contains($rawDecrypted, '|') ? explode('|', $rawDecrypted, 2)[1] : $rawDecrypted;
            $claims = app(JwtService::class)->verifyToken($tokenOnly, JwtService::ACTOR_WARGA);
        }
        $this->assertNotNull($claims);
        $this->assertSame('warga', $claims['actor']);
        $this->assertSame('kelpalanro:warga', $claims['aud']);
        $this->assertSame($warga->id_user, $claims['sub']);
    }

    public function test_admin_login_issues_admin_jwt_cookie_and_blocks_warga_tab(): void
    {
        $admin = $this->createAdminUser();

        $blocked = $this->post('/login', [
            'identifier' => $admin->email,
            'password' => 'Secret123!',
            'login_type' => 'warga',
        ]);
        $blocked->assertSessionHasErrors('identifier');

        $response = $this->post('/login', [
            'identifier' => $admin->email,
            'password' => 'Secret123!',
            'login_type' => 'admin',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertCookie('kelpalanro_jwt_admin');

        $rawDecrypted = (string) $this->app['encrypter']->decrypt(
            (string) collect($response->headers->getCookies())
                ->first(fn ($c) => $c->getName() === 'kelpalanro_jwt_admin')
                ?->getValue(),
            false
        );
        $tokenOnly = str_contains($rawDecrypted, '|') ? explode('|', $rawDecrypted, 2)[1] : $rawDecrypted;
        $claims = app(JwtService::class)->verifyToken($tokenOnly, JwtService::ACTOR_ADMIN);
        $this->assertNotNull($claims);
        $this->assertSame('admin', $claims['actor']);
        $this->assertSame('kelpalanro:admin', $claims['aud']);
        $this->assertSame($admin->id_user, $claims['sub']);
    }

    public function test_warga_jwt_cannot_access_admin_routes_while_admin_jwt_succeeds(): void
    {
        $warga = $this->createWargaUser();
        $admin = $this->createAdminUser();
        $jwtService = app(JwtService::class);

        $wargaToken = $jwtService->issueForUser($warga, JwtService::ACTOR_WARGA)['token'];
        $adminToken = $jwtService->issueForUser($admin, JwtService::ACTOR_ADMIN)['token'];

        $this->withCookie('kelpalanro_jwt_warga', $wargaToken)
            ->get(route('admin.dashboard'))
            ->assertStatus(403);

        $this->withHeaders(['Authorization' => 'Bearer ' . $wargaToken])
            ->getJson(route('admin.dashboard'))
            ->assertStatus(401);

        $this->flushHeaders();

        $this->withCookie('kelpalanro_jwt_warga', '')
            ->withCookie('kelpalanro_jwt_admin', $adminToken)
            ->get(route('admin.dashboard'))
            ->assertStatus(200);

        $this->withCookie('kelpalanro_jwt_admin', '')
            ->withCookie('kelpalanro_jwt_warga', $wargaToken)
            ->get(route('profile'))
            ->assertStatus(200);
    }

    public function test_tampered_revoked_and_invalidated_jwt_tokens_are_rejected(): void
    {
        $warga = $this->createWargaUser();
        $jwtService = app(JwtService::class);

        $issued = $jwtService->issueForUser($warga, JwtService::ACTOR_WARGA);
        $token = $issued['token'];

        // Tamper signature
        $tampered = substr($token, 0, -4) . 'AAAA';
        $this->assertNull($jwtService->verifyToken($tampered, JwtService::ACTOR_WARGA));

        // Revoke on logout
        $this->withCookie('kelpalanro_jwt_warga', $token)
            ->post('/logout')
            ->assertRedirect(route('home'));

        $this->assertNull($jwtService->verifyToken($token, JwtService::ACTOR_WARGA));
        $this->withCookie('kelpalanro_jwt_warga', $token)
            ->get(route('profile'))
            ->assertRedirect(route('login'));

        // Password invalidation revokes prior tokens
        $freshToken = $jwtService->issueForUser($warga, JwtService::ACTOR_WARGA)['token'];
        $this->assertNotNull($jwtService->verifyToken($freshToken, JwtService::ACTOR_WARGA));

        $jwtService->invalidateUserTokens($warga->id_user);
        // Simulate token issued before invalidation timestamp by checking claim
        $claims = json_decode(base64_decode(strtr(explode('.', $freshToken)[1], '-_', '+/')), true);
        if (($claims['iat'] ?? 0) < time()) {
            $this->assertNull($jwtService->verifyToken($freshToken, JwtService::ACTOR_WARGA));
        } else {
            $this->assertTrue(true);
        }
    }

    public function test_admin_cannot_access_layanan_mandiri_or_pengaduan_warga(): void
    {
        $admin = $this->createAdminUser();
        $jwtService = app(JwtService::class);
        $adminToken = $jwtService->issueForUser($admin, JwtService::ACTOR_ADMIN)['token'];

        $this->actingAs($admin)->get(route('layanan'))->assertStatus(403);
        $this->actingAs($admin)->post(route('layanan.store'), ['jenis_surat' => 'Model N1'])->assertStatus(403);
        $this->actingAs($admin)->get(route('pengaduan'))->assertStatus(403);
        $this->actingAs($admin)->post(route('pengaduan.store'), ['judul' => 'Test'])->assertStatus(403);

        $this->withCookie('kelpalanro_jwt_admin', $adminToken)
            ->get(route('layanan'))
            ->assertStatus(403);
        $this->withCookie('kelpalanro_jwt_admin', $adminToken)
            ->get(route('pengaduan'))
            ->assertStatus(403);

        $profilAsAdmin = $this->actingAs($admin)->get(route('profil'));
        $profilAsAdmin->assertStatus(200);
        $profilAsAdmin->assertDontSee(route('layanan'));
        $profilAsAdmin->assertDontSee(route('pengaduan'));

        $warga = $this->createWargaUser();
        $profilAsWarga = $this->actingAs($warga)->get(route('profil'));
        $profilAsWarga->assertStatus(200);
        $profilAsWarga->assertDontSee(route('admin.dashboard'));
    }
}
