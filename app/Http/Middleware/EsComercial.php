<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EsComercial
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();

        if (! $usuario || ! $usuario->rol?->esComercial()) {
            abort(403, 'Acceso exclusivo para socios comerciales.');
        }

        return $next($request);
    }
}
