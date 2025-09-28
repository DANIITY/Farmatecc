<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RestrictGoogleUsers
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // Aquí verificamos si el usuario está autenticado y es un usuario de Google
        if (Auth::check() && Auth::user()->provider === 'google') {
            // Redirigimos al login si es un usuario de Google
            return redirect()->route('login');
        }

        // Continuamos con la solicitud si el usuario no es de Google
        return $next($request);
    }
}
