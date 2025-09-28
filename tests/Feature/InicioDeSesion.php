<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Illuminate\Support\Facades\Artisan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class InicioDeSesion extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        // Migraciones
        Artisan::call('migrate');

        // Creación de usuario
        User::create([
            "name" => "Test",
            "email" => "test@gmail.com",
            "password" => Hash::make('Password1')
        ]);

        // Comprobar carga de página de guardar cita
        $carga = $this->get(route('guardar.cita'));
        $carga->assertStatus(200)->assertSee('citas');

        // Prueba de error al guardar paciente con datos incorrectos
        $errorGuardar = $this->post(route('guardar.paciente'), [
            "email" => "aaa",
            "password" => "1234578"
        ]);
        $errorGuardar->assertStatus(302)->assertRedirect(route('guardar.paciente'))
            ->assertSessionHasErrors([
                'email' => __('validation.email', ['attribute' => 'email']),
                'password' => __('validation.min.string', ['attribute' => 'password', 'min' => 8])
            ]);

        // Prueba de guardar paciente con datos correctos
        $OKGuardar = $this->post(route('guardar.paciente'), [
            "email" => "test@gmail.com",
            "password" => "12345678"
        ]);
        $OKGuardar->assertStatus(302)->assertRedirect(route('pacientes'));
        $this->assertDatabaseHas('users', ['email' => "test@gmail.com"]);

        // Prueba de error al guardar paciente con email duplicado
        $COPIAigual = $this->post(route('guardar.paciente'), [
            "email" => "test@gmail.com",
            "password" => "1234578"
        ]);
        $COPIAigual->assertStatus(302)->assertRedirect(route('guardar.paciente'))
            ->assertSessionHasErrors([
                'email' => __('validation.unique', ['attribute' => 'email']),
                'name' => __('validation.unique', ['attribute' => 'name'])
            ]);

        // Prueba de logout
        $logout = $this->get('/logout');
        $logout->assertStatus(302)->assertRedirect(route('login'));
    }
}
