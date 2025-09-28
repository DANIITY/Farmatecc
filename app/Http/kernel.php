<?php

namespace App\Http;

use App\Http\Middleware\RestrictGoogleUsers;
use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    // Otros códigos...

    protected $routeMiddleware = [
        // Otros middlewares...
        'restrict.google' => RestrictGoogleUsers::class,
    ];
}
