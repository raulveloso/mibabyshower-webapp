<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Verificar si el usuario está autenticado
        if (!auth()->check()) {
            return redirect('login');
        }

        // 2. Verificar si el rol del usuario coincide con el requerido en la ruta
        if (auth()->user()->role !== $role) {
            // Si es organizador y trata de entrar al panel admin, le mostramos error 403
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }

        return $next($request);
    }
}