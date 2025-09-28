<?php

use App\Http\Controllers\acceptdateController;
use App\Http\Controllers\EspecialidadController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\ConsultoriosController;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\MediReceController;
use App\Http\Controllers\MateUsuController;
use App\Http\Controllers\HelloControler;
use App\Http\Controllers\DoctorDashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CryptoController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;

Route::get('auth/redirect', [AuthController::class, 'redirectToProvider'])->name('auth.redirect');
Route::get('auth/callback', [AuthController::class, 'handleProviderCallback'])->name('auth.callback');

Route::get('/', function () {
    return view('welcome');
});


Route::get('/hola', [HelloControler::class,'index']);

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('auth');

Route::post('/hash-password', [LoginController::class, 'hashPassword']);
Route::post('/verify-password', [LoginController::class, 'verifyPassword']);
Route::post('/encrypt-data', [LoginController::class, 'encryptData']);
Route::post('/decrypt-data', [LoginController::class, 'decryptData']);

// Rutas para Especialidades
Route::middleware('auth')->group(function () {
    Route::get('especialidad/nueva', [EspecialidadController::class, 'index'])->name('nueva.especialidad');
    Route::get('especialidades', [EspecialidadController::class, 'list'])->name('especialidades');
    Route::post('especialidad/guardar', [EspecialidadController::class, 'save'])->name('guardar.especialidad');
    Route::post('especialidad/borrar', [EspecialidadController::class, 'delete'])->name('borrar.especialidad');
});

// Rutas para Doctores
Route::middleware('auth')->group(function () {
    Route::get('doctor/nueva', [DoctorController::class, 'index'])->name('nueva.doctor');
    Route::get('doctores', [DoctorController::class, 'list'])->name('doctores');
    Route::post('doctor/guardar', [DoctorController::class, 'save'])->name('guardar.doctor');
    Route::post('doctor/borrar', [DoctorController::class, 'delete'])->name('borrar.doctor');
    Route::put('doctor/{id}', [DoctorController::class, 'update'])->name('actualizar.doctor'); // Ajuste a PUT
});

// Rutas para Consultorios
Route::middleware('auth')->group(function () {
    Route::get('consultorio/nueva', [ConsultoriosController::class, 'index'])->name('nueva.consultorio');
    Route::get('consultorios', [ConsultoriosController::class, 'list'])->name('consultorios');
    Route::post('consultorio/guardar', [ConsultoriosController::class, 'save'])->name('guardar.consultorio');
    Route::post('consultorio/borrar', [ConsultoriosController::class, 'delete'])->name('borrar.consultorio');
});

// Rutas para Pacientes
Route::middleware('auth')->group(function () {
    Route::get('paciente/nueva', [PacienteController::class, 'index'])->name('nueva.paciente');
    Route::get('pacientes', [PacienteController::class, 'list'])->name('pacientes');
    Route::post('paciente/guardar', [PacienteController::class, 'save'])->name('guardar.paciente');
    Route::post('paciente/borrar', [PacienteController::class, 'delete'])->name('borrar.paciente');
    Route::put('paciente/actualizar/{id}', [PacienteController::class, 'update'])->name('actualizar.paciente'); // Agregar la ruta para actualizar paciente

});

// Rutas para Medicamentos
Route::middleware('auth')->group(function () {
    Route::get('medicamento/nueva', [MedicamentoController::class, 'index'])->name('nueva.medicamento');
    Route::get('medicamentos', [MedicamentoController::class, 'list'])->name('medicamentos');
    Route::post('medicamento/guardar', [MedicamentoController::class, 'save'])->name('guardar.medicamento');
    Route::post('medicamento/borrar', [MedicamentoController::class, 'delete'])->name('borrar.medicamento');
});

// Rutas para Materiales
Route::middleware('auth')->group(function () {
    Route::get('material/nueva', [MaterialController::class, 'index'])->name('nueva.material');
    Route::get('materiales', [MaterialController::class, 'list'])->name('materiales');
    Route::post('material/guardar', [MaterialController::class, 'save'])->name('guardar.material');
    Route::post('material/borrar', [MaterialController::class, 'delete'])->name('borrar.material');
});

// Rutas para Citas
Route::middleware('auth')->group(function () {
    Route::get('cita/nueva', [CitaController::class, 'index'])->name('nueva.cita');
    Route::get('cita/{id}/editar', [CitaController::class, 'editar'])->name('editar.cita');
    Route::get('cita/{id}/citasEdit', [CitaController::class, 'citasEdit'])->name('citasEdit.cita');
    Route::get('citasAcep', [CitaController::class, 'listT'])->name('citasAcep');
    Route::get('citas', [CitaController::class, 'list'])->name('citas');
    Route::post('cita/guardar', [CitaController::class, 'save'])->name('guardar.cita');
    Route::post('cita/borrar', [CitaController::class, 'delete'])->name('borrar.cita');
    
});

// Rutas para Citas Aceptadas
Route::middleware('auth')->group(function () {
    Route::get('citas_Acep', [acceptdateController::class, 'index'])->name('nueva.citasAcep');
    Route::get('citaregisto/nueva', [acceptdateController::class, 'list'])->name('nueva.citaregisto');
    Route::post('citaregisto/guardar', [acceptdateController::class, 'save'])->name('guardar.citaregisto');
    Route::post('citaregisto/borrar', [acceptdateController::class, 'delete'])->name('borrar.citaregisto');
});

// Rutas para Medicamentos Recetados
Route::middleware('auth')->group(function () {
    //Route::get('medirece/nueva', [MediReceController::class, 'index'])->name('nueva.medirece');
    Route::get('medirece/create/{id_cit?}', [MediReceController::class, 'create'])->name('nueva.medirece');
    Route::get('materiales_recetado', [MediReceController::class, 'list'])->name('materiales_recetado');
    Route::post('medirece/guardar', [MediReceController::class, 'save'])->name('guardar.medirece');
    Route::post('medirece/borrar', [MediReceController::class, 'delete'])->name('borrar.medirece');
});

// Rutas para Materiales Usados
Route::middleware('auth')->group(function () {
    Route::get('mateusu/nueva', [MateUsuController::class, 'index'])->name('nueva.mateusu');
    Route::get('materiales_usados', [MateUsuController::class, 'list'])->name('materiales_usados');
    Route::post('mateusu/guardar', [MateUsuController::class, 'save'])->name('guardar.mateusu');
    Route::post('mateusu/borrar', [MateUsuController::class, 'delete'])->name('borrar.mateusu');
});

// Rutas para el Dashboard del Doctor
Route::middleware('auth')->group(function () {
    Route::get('/home', [DoctorDashboardController::class, 'index'])->name('home');
});

Route::get('/privacidad', function () {
    return view('privacidad');
});

Route::post('/hash-password', [CryptoController::class, 'hashPassword']);
Route::post('/verify-password', [CryptoController::class, 'verifyPassword']);
Route::post('/encrypt-data', [CryptoController::class, 'encryptData']);
Route::post('/decrypt-data', [CryptoController::class, 'decryptData']);

// Middleware para restringir acceso a usuarios de Google
Route::group(['middleware' => ['restrict.google']], function () {
    return view('access-denied');
    // Otras rutas que desees proteger
});

// Ruta para el acceso denegado
Route::get('/access-denied', function () {
    return view('access-denied');
});

// Rutas de autenticación
Auth::routes();

// Ruta para la página de inicio después del login


Route::get('/welcome', function () {
    return view('welcome');
});



Route::post('/auto-logout', function () {
    if (Auth::check()) {
        Auth::logout();
    }
    return redirect('/'); // Redirige a la página de inicio después de cerrar sesión
})->name('auto.logout');

Route::get('auth/google', [AuthController::class, 'redirectToProvider'])->name('auth.google');
Route::get('auth/callback', [AuthController::class, 'handleProviderCallback'])->name('auth.callback');
Route::post('auth/google-login', [AuthController::class, 'googleLogin'])->name('auth.google-login');
Route::post('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');