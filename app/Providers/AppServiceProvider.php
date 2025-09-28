<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Doctor;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as BaseServiceProvider;

class AppServiceProvider extends BaseServiceProvider
{
    /**
     * Register any application services.
     */
    public function register()
    {
        // 
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        Gate::define('doctor', function (User $user) {
            // Consulta para verificar si el correo del usuario está presente en la tabla doctores
            $isDoctor = Doctor::where('user_id', $user->id)->exists();
            return $isDoctor;
        });
        Gate::define('not-doctor', function (User $user) {
            return !Doctor::where('user_id', $user->id)->exists();
        });
    }
}
