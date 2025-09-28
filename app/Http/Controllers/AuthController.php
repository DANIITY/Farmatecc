<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Google_Client;

class AuthController extends Controller
{
    // Redirigir al usuario al proveedor de OAuth
    public function redirectToProvider()
    {
        $clientId = config('services.google.client_id');
        $redirectUri = route('auth.callback');
        $scope = 'email profile';

        $authUrl = "https://accounts.google.com/o/oauth2/auth?" . http_build_query([
            'response_type' => 'code',
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'scope' => $scope,
            'access_type' => 'offline',
        ]);

        return redirect($authUrl);
    }

    // Manejar el callback del proveedor de OAuth
    public function handleProviderCallback(Request $request)
{
    $code = $request->query('code');
    $clientId = config('services.google.client_id');
    $clientSecret = config('services.google.client_secret');
    $redirectUri = route('auth.callback');

    // Obtener el token de acceso
    $response = Http::post('https://oauth2.googleapis.com/token', [
        'code' => $code,
        'client_id' => $clientId,
        'client_secret' => $clientSecret,
        'redirect_uri' => $redirectUri,
        'grant_type' => 'authorization_code',
    ]);

    $data = $response->json();
    $accessToken = $data['access_token'];

    // Obtener la información del usuario
    $userInfoResponse = Http::withHeaders([
        'Authorization' => "Bearer {$accessToken}"
    ])->get('https://www.googleapis.com/oauth2/v2/userinfo');

    $userInfo = $userInfoResponse->json();

    // Crear o actualizar el usuario en la tabla 'users'
    $user = User::updateOrCreate(
        ['email' => $userInfo['email']],
        [
            'name' => $userInfo['name'],
            'avatar' => $userInfo['picture'],
            'password' => null, // Se establece como null porque el usuario se autentica mediante Google
           
        ]
    );

    // Crear o actualizar el paciente en la tabla 'pacientes'
    $paciente = \App\Models\Paciente::updateOrCreate(
        ['email' => $userInfo['email']],
        [
            'nombre' => $userInfo['name'],
            'idusr' => $user->id,
            // Otros campos relevantes pueden ser añadidos aquí
        ]
    );

    // Iniciar sesión en Laravel
    Auth::login($user);

    // Generar un token de autenticación
    $token = $user->createToken('AuthToken')->plainTextToken;

    // Redirigir a la página principal de la aplicación React con el token
    return redirect('https://localhost:3000/home?token=' . $token);  // Reemplaza 'http://tu-dominio.com/home' con la URL correcta de tu aplicación React
}

    // Manejar la autenticación de Google mediante tokenId (si se necesita)
    public function googleLogin(Request $request)
    {
        $tokenId = $request->input('tokenId');

        $client = new Google_Client(['client_id' => config('services.google.client_id')]);
        $payload = $client->verifyIdToken($tokenId);

        if ($payload) {
            $email = $payload['email'];
            // Autenticar al usuario en tu sistema
            $user = User::where('email', $email)->first();

            if ($user) {
                // Generar token para el usuario y devolverlo
                $token = $user->createToken('AuthToken')->plainTextToken;
                return response()->json(['acceso' => 'ok', 'token' => $token, 'email' => $email]);
            } else {
                return response()->json(['acceso' => 'error', 'error' => 'Usuario no encontrado'], 401);
            }
        } else {
            return response()->json(['acceso' => 'error', 'error' => 'Token inválido'], 401);
        }
    }
    public function logout(Request $request)
{
    Auth::logout();

    // Revocar el token de acceso
    $request->user()->currentAccessToken()->delete();

    // Redirigir a una página de confirmación o de inicio de sesión
    return redirect()->route('login');
}

}
