<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnforceHttps
{
    public function handle(Request $request, Closure $next)
    {
        // Verifica si la variable de entorno HTTPS está activada y si la solicitud no es segura
        if (env('HTTPS', false) && !$request->secure()) {
            // Redirige la solicitud a la versión segura (HTTPS)
            return redirect()->secure($request->getRequestUri());
        }

        return $next($request);
    }
}

