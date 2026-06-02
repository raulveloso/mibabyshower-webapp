<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAccountIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Si el usuario inició sesión, pero su cuenta está marcada como inactiva (false)
        if (auth()->check() && !auth()->user()->is_active) {
            
            // 1. Cerramos su sesión
            auth()->logout();
            
            // 2. Destruimos los tokens de seguridad de la sesión actual
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            // 3. Lo redirigimos a la página principal con un mensaje
            return redirect('/')->with('error', 'Tu cuenta ha sido suspendida por un administrador. Contacta a soporte.');
        }

        // Si todo está bien, lo dejamos pasar
        return $next($request);
    }
}
