<?php

namespace App\Http\Middleware;

use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DenyAdminActorMiddleware
{
    public function __construct(public JwtService $jwtService) { }

    /**
     * Block admin accounts from accessing citizen-only service portals.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->role === JwtService::ACTOR_ADMIN) {
            abort(403, 'Akses ditolak. Akun admin tidak diperkenankan mengakses layanan surat atau pengaduan warga.');
        }

        $token = $request->bearerToken() ?: $request->cookie($this->jwtService->cookieName(JwtService::ACTOR_ADMIN));
        if (is_string($token) && $token !== '' && $this->jwtService->verifyToken($token, JwtService::ACTOR_ADMIN) !== null) {
            abort(403, 'Akses ditolak. Akun admin tidak diperkenankan mengakses layanan surat atau pengaduan warga.');
        }

        return $next($request);
    }
}
