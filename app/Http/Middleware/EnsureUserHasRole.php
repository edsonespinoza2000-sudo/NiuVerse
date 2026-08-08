<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403, 'Debes iniciar sesión.');
        }

        if ($user->isBanned()) {
            abort(403, 'Tu cuenta ha sido suspendida.');
        }

        if ($role === 'admin' && ! $user->isAdmin()) {
            abort(403, 'No tienes permisos de administrador.');
        }

        return $next($request);
    }
}