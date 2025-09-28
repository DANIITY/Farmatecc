<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    protected function attemptLogin(Request $request)
{
    // Validación de las credenciales del usuario
    if (!Auth::attempt($request->only('email', 'password'))) {
        return $this->sendFailedLoginResponse($request); // Manejo de respuesta de error
    }

    // Verificar si el usuario está ligado a un paciente
    $user = Auth::user(); // $user es el objeto User autenticado
    if ($this->isPacienteLinked($user)) {
        Auth::logout(); // Cerrar sesión si el usuario está ligado a un paciente
        return redirect()->route('login')->withErrors([
            'error' => 'No se permite el acceso para usuarios ligados a pacientes. Favor de ir a react usuario.'
        ]); // Redirige con mensaje de error
    }

    return redirect()->intended($this->redirectPath()); // Redirige al usuario autenticado a la ruta prevista
}

    /**
     * Determine if the user is linked to a patient.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    protected function isPacienteLinked(User $user)
    {
        // Verifica si el usuario tiene una relación con un paciente
        return $user->paciente()->exists();
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

}
