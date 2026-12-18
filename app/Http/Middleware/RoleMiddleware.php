<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** role:teacher,editor — izinkan bila pengguna memiliki salah satu peran. */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $u = $request->user();
        if (! $u || ! collect($roles)->contains(fn ($r) => $u->hasRole($r))) {
            abort(403, 'Halaman ini tidak tersedia untuk peran Anda.');
        }

        return $next($request);
    }
}
