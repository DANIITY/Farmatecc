<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class DoctorPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->isDoctor(); // Implementa la lógica según cómo determinas si un usuario es doctor
    }

    // Otros métodos de autorización según sea necesario
}
