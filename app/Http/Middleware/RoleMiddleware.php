<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role   // <– role yang diminta dari route: role:admin / role:siswa
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (!$user || $user->role !== $role) {
            abort(
                403,
                'ANDA TIDAK PUNYA AKSES KE HALAMAN INI. ' .
                '(ROLE USER: ' . ($user->role ?? 'GUEST') . ', BUTUH: ' . $role . ')'
            );
        }

        return $next($request);
    }
}
