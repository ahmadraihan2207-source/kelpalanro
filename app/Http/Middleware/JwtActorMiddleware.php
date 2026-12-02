<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class JwtActorMiddleware
{
    public function __construct(public JwtService $jwtService) { }

    /**
     * Authenticate requests using actor-scoped JWTs while preserving test/session compatibility.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ?string $expectedActor = null): Response
    {
        $candidateActors = $expectedActor !== null
            ? [$expectedActor]
            : [JwtService::ACTOR_WARGA, JwtService::ACTOR_ADMIN];

        $bearerToken = $request->bearerToken();
        $foundAnyToken = $bearerToken !== null && $bearerToken !== '';

        foreach ($candidateActors as $actor) {
            $cookieName = $this->jwtService->cookieName($actor);
            $cookieToken = $request->cookie($cookieName);

            if ($cookieToken !== null && $cookieToken !== '') {
                $foundAnyToken = true;
            }

            $token = $bearerToken ?: $cookieToken;
            if (! is_string($token) || $token === '') {
                continue;
            }

            $claims = $this->jwtService->verifyToken($token, $actor);
            if ($claims === null) {
                continue;
            }

            $user = User::find((string) $claims['sub']);
            if (! $user || $user->role !== $actor) {
                continue;
            }

            Auth::setUser($user);
            $request->setUserResolver(static fn () => $user);
            $request->attributes->set('jwt_actor', $actor);
            $request->attributes->set('jwt_claims', $claims);

            return $next($request);
        }

        if ($foundAnyToken || ($expectedActor !== null && $this->hasOtherActorCookie($request, $expectedActor))) {
            return $this->rejectInvalidToken($request, $expectedActor, $candidateActors);
        }

        // Allow Laravel test actingAs() or existing session when no JWT cookie/header is attached,
        // but still enforce revocation/invalidation if the session carries a bound jwt_jti.
        $sessionUser = $request->user();
        if ($sessionUser instanceof User) {
            if ($request->hasSession() && $request->session()->has('jwt_jti')) {
                $isActive = $this->jwtService->isSessionTokenActive(
                    (string) $sessionUser->id_user,
                    (string) $request->session()->get('jwt_jti'),
                    (int) $request->session()->get('jwt_iat_us', 0)
                );

                if (! $isActive) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return $this->unauthenticatedResponse($request);
                }
            }

            if ($expectedActor !== null && $sessionUser->role !== $expectedActor) {
                abort(403, 'Akses ditolak. Aktor akun Anda tidak sesuai untuk halaman ini.');
            }

            $request->attributes->set('jwt_actor', $sessionUser->role);

            return $next($request);
        }

        return $this->unauthenticatedResponse($request);
    }

    /**
     * Reject invalid, expired, revoked, or wrong-actor JWTs.
     *
     * @param  array<int, string>  $candidateActors
     */
    private function rejectInvalidToken(Request $request, ?string $expectedActor, array $candidateActors): Response
    {
        if (Auth::check()) {
            Auth::logout();
        }

        $response = $expectedActor !== null && $this->hasOtherActorCookie($request, $expectedActor)
            ? ($request->expectsJson()
                ? response()->json(['message' => 'Akses ditolak. Token aktor tidak sesuai.'], 403)
                : abort(403, 'Akses ditolak. Token aktor tidak sesuai.'))
            : $this->unauthenticatedResponse($request);

        foreach ($candidateActors as $actor) {
            $response->headers->setCookie($this->jwtService->forgetCookie($actor));
        }

        return $response;
    }

    private function hasOtherActorCookie(Request $request, string $expectedActor): bool
    {
        $otherActor = $expectedActor === JwtService::ACTOR_ADMIN
            ? JwtService::ACTOR_WARGA
            : JwtService::ACTOR_ADMIN;

        $otherToken = $request->cookie($this->jwtService->cookieName($otherActor));

        return is_string($otherToken) && $otherToken !== '';
    }

    private function unauthenticatedResponse(Request $request): Response
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Silakan login terlebih dahulu.'], 401);
        }

        return redirect()->guest(route('login'))
            ->with('error', 'Sesi autentikasi JWT tidak valid atau telah berakhir. Silakan login kembali.');
    }
}
