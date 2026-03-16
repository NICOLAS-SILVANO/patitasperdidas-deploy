<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EsSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();

        if (! $usuario || ! $usuario->rol?->esSuperAdmin()) {
            abort(403, 'Acceso exclusivo para Super Administradores.');
        }

        return $next($request);
    }
}
