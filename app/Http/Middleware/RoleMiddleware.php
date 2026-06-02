<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Verificamos si el usuario está logueado y si su rol coincide con el requerido
        if (auth()->check() && auth()->user()->role === $role) {
            return $next($request);
        }

        // Si no es admin, lo rebotamos con un error 403 (Prohibido)
        abort(403, 'Acceso no autorizado. Se requiere nivel de administrador.');
    }
}