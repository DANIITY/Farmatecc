<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\ConsultoriosController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\EspecialidadController;
use App\Http\Controllers\LoginController as ControllersLoginController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\MateUsuController;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\MediReceController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\acceptdateController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\CryptoController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('auth/redirect', [AuthController::class, 'redirectToProvider'])->name('auth.redirect');
Route::get('auth/callback', [AuthController::class, 'handleProviderCallback'])->name('auth.callback');
Route::post('auth/google-login', [AuthController::class, 'googleLogin']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::post('login',[ControllersLoginController::class,'login']);

Route::get('pacientes', [PacienteController::class, 'listAPI']);
Route::get('paciente/{email}', [PacienteController::class, 'getByEmail']);
Route::get('paciente/usuario/{idusr}', [PacienteController::class, 'getPacienteByUserId']);
Route::post('paciente/guardar', [PacienteController::class, 'saveAPI']);
Route::post('paciente/actualizar', [PacienteController::class, 'updateAPI']);
Route::post('paciente/borrar', [PacienteController::class, 'deleteAPI']);
Route::post('paciente/validarContrasena', [PacienteController::class, 'validarContrasena']);
Route::post('paciente/actualizar', [PacienteController::class, 'actualizar']);




Route::get('especialidades',[EspecialidadController::class,'listAPI']);
Route::post('especialidad',[EspecialidadController::class,'getAPI']);
Route::post('especialidad/guardar',[EspecialidadController::class,'saveAPI']);
Route::post('especialidad/borrar',[EspecialidadController::class,'deleteAPI']);

Route::get('doctores',[DoctorController::class,'listAPI']);
Route::get('doctor',[DoctorController::class,'getAPI']);
Route::post('doctor/guardar',[DoctorController::class,'saveAPI']);
Route::post('doctor/borrar',[DoctorController::class,'deleteAPI']);

Route::get('consultorios',[ConsultoriosController::class,'listAPI']);
Route::post('consultorio',[ConsultoriosController::class,'getAPI']);
Route::post('consultorios/guardar',[ConsultoriosController::class,'saveAPI']);
Route::post('consultorio/borrar',[ConsultoriosController::class,'deleteAPI']);

Route::get('citas',[CitaController::class,'listAPI']);
Route::post('/cita',[CitaController::class,'getAPI']);
Route::post('/citas/guardar',[CitaController::class,'guardar']);
Route::post('cita/borrar',[CitaController::class,'deleteAPI']);
Route::get('/citas', [CitaController::class, 'getCitasForAuthenticatedUser']);
// routes/api.php
Route::get('/citas-with-patient', [CitaController::class, 'apiListWithPatient']);
// En routes/api.php
Route::get('citas/validar', [CitaController::class, 'validar'])->name('citas.validar');



// Nuevas rutas para las funciones API duplicadas
Route::post('/citas/apiGuardar', [CitaController::class, 'apiSave']); // Guardar cita (API)
Route::delete('/citas/apiEliminar', [CitaController::class, 'apiDelete']); // Eliminar cita (API)
Route::get('/citas/apiIndex', [CitaController::class, 'apiIndex']); // Índice de citas (API)
Route::get('/citas/apiEditar/{id}', [CitaController::class, 'apiEditar']); // Editar cita (API)
Route::get('/citas/apiList', [CitaController::class, 'apiList']); // Listar citas (API)
Route::get('/citas/apiListT', [CitaController::class, 'apiListT']); // Listar todas las citas (API)

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/api/citas/user', [CitaController::class, 'getCitasForAuthenticatedUser']);
});
Route::get('/citas-usuario', [CitaController::class, 'getCitasByUser'])->middleware('auth:api');


Route::get('materiales',[MaterialController::class,'listAPI']);
Route::post('material',[MaterialController::class,'getAPI']);
Route::post('material/guardar',[MaterialController::class,'saveAPI']);
Route::post('material/borrar',[MaterialController::class,'deleteAPI']);

Route::get('materiales_usados',[MateUsuController::class,'listAPI']);
Route::post('mateusu',[MateUsuController::class,'getAPI']);
Route::post('mateusu/guardar',[MateUsuController::class,'saveAPI']);
Route::post('mateusu/borrar',[MateUsuController::class,'deleteAPI']);

Route::get('medicamentos',[MedicamentoController::class,'listAPI']);
Route::post('medicamento',[MedicamentoController::class,'getAPI']);
Route::post('medicamento/guardar',[MedicamentoController::class,'saveAPI']);
Route::post('medicamento/borrar',[MedicamentoController::class,'deleteAPI']);

Route::get('materiales_recetado',[MediReceController::class,'listAPI']);
Route::post('medirece',[MediReceController::class,'getAPI']);
Route::post('medirece/guardar',[MediReceController::class,'saveAPI']);
Route::get('/materiales_recetados/validar', [MediReceController::class, 'validar'])->name('materiales_recetados.validar');
Route::get('/materiales_recetados-paciente', [MediReceController::class, 'listAPI']);


Route::post('medirece/borrar',[MediReceController::class,'deleteAPI']);

Route::get('citas_acep',[acceptdateController::class,'listAPI']);
Route::post('citasAcep',[acceptdateController::class,'getAPI']);
Route::post('citasAcep/guardar',[acceptdateController::class,'saveAPI']);
Route::post('citasAcep/borrar',[acceptdateController::class,'deleteAPI']);
Route::middleware('auth:api')->get('/citas', [CitaController::class, 'getCitasForAuthenticatedUser']);

Route::post('/log', [LogController::class, 'store']);
Route::get('/log', [LogController::class, 'store']);
Route::get('/log', [LogController::class, 'index']);

Route::post('/hash-password', [CryptoController::class, 'hashPassword']);
Route::post('/verify-password', [CryptoController::class, 'verifyPassword']);
Route::post('/encrypt-data', [CryptoController::class, 'encryptData']);
Route::post('/decrypt-data', [CryptoController::class, 'decryptData']);



// Redirigir al usuario al proveedor de OAuth (si es necesario)
Route::get('auth/redirect', [AuthController::class, 'redirectToProvider'])->name('auth.redirect');

// Manejar el callback del proveedor de OAuth (si es necesario)
Route::get('auth/callback', [AuthController::class, 'handleProviderCallback'])->name('auth.callback');

// Manejar el login con Google usando tokenId
Route::post('/google-login', [AuthController::class, 'googleLogin']);