<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();

        if (! $usuario || ! $usuario->rol?->esAdmin()) {
            abort(403, 'Acceso exclusivo para administradores.');
        }

        return $next($request);
    }
}
