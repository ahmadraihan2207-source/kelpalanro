<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Cookie;

class JwtService
{
    public const ACTOR_ADMIN = 'admin';
    public const ACTOR_WARGA = 'warga';

    /**
     * Issue a signed HS256 JWT scoped to a specific actor ('admin' or 'warga').
     *
     * @return array{token: string, jti: string, actor: string, ttl_minutes: int, expires_at: int}
     */
    public function issueForUser(User $user, string $actor, bool $remember = false): array
    {
        $actorConfig = $this->actorConfig($actor);
        if ($user->role !== $actor) {
            throw new \InvalidArgumentException("User role [{$user->role}] does not match actor [{$actor}].");
        }

        $now = time();
        $nowUs = (int) floor(microtime(true) * 1000000);
        $ttlMinutes = $remember
            ? (int) ($actorConfig['remember_ttl_minutes'] ?? $actorConfig['ttl_minutes'])
            : (int) $actorConfig['ttl_minutes'];
        $expiresAt = $now + ($ttlMinutes * 60);
        $jti = (string) Str::uuid();

        $header = $this->base64UrlEncode(json_encode([
            'alg' => 'HS256',
            'typ' => 'JWT',
        ], JSON_THROW_ON_ERROR));

        $payload = $this->base64UrlEncode(json_encode([
            'iss' => (string) config('jwt.issuer', 'http://localhost'),
            'aud' => (string) $actorConfig['audience'],
            'sub' => (string) $user->id_user,
            'actor' => $actor,
            'role' => (string) $user->role,
            'jti' => $jti,
            'iat' => $now,
            'iat_us' => $nowUs,
            'nbf' => $now,
            'exp' => $expiresAt,
        ], JSON_THROW_ON_ERROR));

        $signature = $this->base64UrlEncode(
            hash_hmac('sha256', "{$header}.{$payload}", $this->signingKey(), true)
        );

        return [
            'token' => "{$header}.{$payload}.{$signature}",
            'jti' => $jti,
            'iat_us' => $nowUs,
            'actor' => $actor,
            'ttl_minutes' => $ttlMinutes,
            'expires_at' => $expiresAt,
        ];
    }

    /**
     * Verify a JWT token and enforce exact actor, audience, expiry, and revocation checks.
     *
     * @return array<string, mixed>|null
     */
    public function verifyToken(string $token, string $expectedActor): ?array
    {
        $actorConfig = $this->actorConfig($expectedActor);
        $parts = explode('.', trim($token));
        if (count($parts) !== 3) {
            return null;
        }

        [$headerB64, $payloadB64, $signatureB64] = $parts;
        if ($headerB64 === '' || $payloadB64 === '' || $signatureB64 === '') {
            return null;
        }

        $headerJson = $this->base64UrlDecode($headerB64);
        $payloadJson = $this->base64UrlDecode($payloadB64);
        $actualSignature = $this->base64UrlDecode($signatureB64);

        if ($headerJson === null || $payloadJson === null || $actualSignature === null) {
            return null;
        }

        try {
            $header = json_decode($headerJson, true, 16, JSON_THROW_ON_ERROR);
            $payload = json_decode($payloadJson, true, 16, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return null;
        }

        if (! is_array($header) || ! is_array($payload)) {
            return null;
        }

        if (($header['alg'] ?? null) !== 'HS256' || ($header['typ'] ?? null) !== 'JWT') {
            return null;
        }

        $expectedSignature = hash_hmac('sha256', "{$headerB64}.{$payloadB64}", $this->signingKey(), true);
        if (! hash_equals($expectedSignature, $actualSignature)) {
            return null;
        }

        $now = time();
        $sub = (string) ($payload['sub'] ?? '');
        $jti = (string) ($payload['jti'] ?? '');
        $actor = (string) ($payload['actor'] ?? '');
        $aud = (string) ($payload['aud'] ?? '');
        $iss = (string) ($payload['iss'] ?? '');
        $iat = (int) ($payload['iat'] ?? 0);
        $nbf = (int) ($payload['nbf'] ?? 0);
        $exp = (int) ($payload['exp'] ?? 0);

        if ($sub === '' || $jti === '' || $actor !== $expectedActor) {
            return null;
        }

        if ($aud !== (string) $actorConfig['audience'] || $iss !== (string) config('jwt.issuer', 'http://localhost')) {
            return null;
        }

        if ($nbf > $now || $exp <= $now) {
            return null;
        }

        if (Cache::has($this->revokedCacheKey($jti))) {
            return null;
        }

        $iatUs = (int) ($payload['iat_us'] ?? ($iat * 1000000));
        $invalidBeforeUs = (int) Cache::get($this->invalidBeforeCacheKey($sub), 0);
        if ($invalidBeforeUs > 0 && $iatUs < $invalidBeforeUs) {
            return null;
        }

        return $payload;
    }

    /**
     * Revoke a specific JWT by storing its jti in cache until expiration.
     */
    public function revokeToken(?string $token, string $expectedActor): void
    {
        if (! $token) {
            return;
        }

        $claims = $this->verifyToken($token, $expectedActor);
        if (! $claims) {
            return;
        }

        $jti = (string) ($claims['jti'] ?? '');
        $exp = (int) ($claims['exp'] ?? 0);
        $ttlSeconds = max(1, $exp - time());

        if ($jti !== '') {
            Cache::put($this->revokedCacheKey($jti), true, $ttlSeconds);
        }
    }

    /**
     * Invalidate all previously issued JWTs for a user (e.g. after password change/reset).
     */
    public function invalidateUserTokens(string $userId): void
    {
        $prev = (int) Cache::get($this->invalidBeforeCacheKey($userId), 0);
        $nowUs = max($prev + 1, (int) floor(microtime(true) * 1000000) + 1);
        Cache::forever($this->invalidBeforeCacheKey($userId), $nowUs);
    }

    /**
     * Check whether a session-bound JWT (jti + iat_us) is still active.
     */
    public function isSessionTokenActive(string $userId, ?string $jti, int $iatUs): bool
    {
        if (! $jti) {
            return false;
        }

        if (Cache::has($this->revokedCacheKey($jti))) {
            return false;
        }

        $invalidBeforeUs = (int) Cache::get($this->invalidBeforeCacheKey($userId), 0);
        if ($invalidBeforeUs > 0 && $iatUs < $invalidBeforeUs) {
            return false;
        }

        return true;
    }

    /**
     * Build an HttpOnly cookie carrying the actor-scoped JWT.
     */
    public function makeCookie(string $actor, string $token, int $ttlMinutes): Cookie
    {
        $actorConfig = $this->actorConfig($actor);

        return cookie(
            name: (string) $actorConfig['cookie'],
            value: $token,
            minutes: $ttlMinutes,
            path: '/',
            domain: config('session.domain'),
            secure: (bool) config('session.secure', false),
            httpOnly: true,
            raw: false,
            sameSite: (string) config('session.same_site', 'lax')
        );
    }

    /**
     * Build an expired cookie to clear the actor-scoped JWT.
     */
    public function forgetCookie(string $actor): Cookie
    {
        $actorConfig = $this->actorConfig($actor);

        return cookie()->forget(
            name: (string) $actorConfig['cookie'],
            path: '/',
            domain: config('session.domain')
        );
    }

    /**
     * Get the cookie name for an actor.
     */
    public function cookieName(string $actor): string
    {
        return (string) $this->actorConfig($actor)['cookie'];
    }

    /**
     * @return array<string, mixed>
     */
    private function actorConfig(string $actor): array
    {
        $config = config("jwt.actors.{$actor}");
        if (! is_array($config)) {
            throw new \InvalidArgumentException("Unsupported JWT actor [{$actor}].");
        }

        return $config;
    }

    private function signingKey(): string
    {
        $secret = (string) config('jwt.secret', '');
        if ($secret === '') {
            throw new \RuntimeException('JWT_SECRET atau APP_KEY harus dikonfigurasi.');
        }

        if (str_starts_with($secret, 'base64:')) {
            $decoded = base64_decode(substr($secret, 7), true);
            if ($decoded !== false && $decoded !== '') {
                return hash('sha256', $decoded, true);
            }
        }

        return hash('sha256', $secret, true);
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $data): ?string
    {
        $remainder = strlen($data) % 4;
        if ($remainder > 0) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        $decoded = base64_decode(strtr($data, '-_', '+/'), true);

        return $decoded === false ? null : $decoded;
    }

    private function revokedCacheKey(string $jti): string
    {
        return "jwt_revoked:{$jti}";
    }

    private function invalidBeforeCacheKey(string $userId): string
    {
        return "jwt_invalid_before:{$userId}";
    }
}
