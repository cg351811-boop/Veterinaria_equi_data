<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CaballoController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\TratamientoController;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\ExpedienteController;
use App\Http\Controllers\PropietarioController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;

// Autenticación
Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/inicio', [DashboardController::class, 'index'])->name('dashboard');

    // Configuración de Perfil Personal (Todos los usuarios)
    Route::get('/mi-perfil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/mi-perfil', [ProfileController::class, 'update'])->name('profile.update');

    // Expedientes Clínicos
    Route::get('/expedientes', [ExpedienteController::class, 'index'])->name('expedientes.index');

    // Caballos
    Route::get('/caballos', [CaballoController::class, 'index'])->name('caballos.index');
    Route::get('/caballos/{id}', [CaballoController::class, 'show'])->name('caballos.show');

    // Consultas
    Route::get('/consultas', [ConsultaController::class, 'index'])->name('consultas.index');
    Route::get('/consultas/{id}', [ConsultaController::class, 'show'])->name('consultas.show');

    // Tratamientos
    Route::get('/tratamientos', [TratamientoController::class, 'index'])->name('tratamientos.index');

    // Propietarios
    Route::get('/propietarios', [PropietarioController::class, 'index'])->name('propietarios.index');
    Route::get('/propietarios/{id}/editar', [PropietarioController::class, 'edit'])->name('propietarios.edit');
    Route::put('/propietarios/{id}', [PropietarioController::class, 'update'])->name('propietarios.update');

    // Reportes
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');

    // Rutas para Médico y Admin
    Route::middleware(['role:admin,medico'])->group(function () {
        // Caballos: Crear y editar
        Route::get('/caballos-nuevo', [CaballoController::class, 'create'])->name('caballos.create');
        Route::post('/caballos', [CaballoController::class, 'store'])->name('caballos.store');
        Route::get('/caballos/{id}/editar', [CaballoController::class, 'edit'])->name('caballos.edit');
        Route::put('/caballos/{id}', [CaballoController::class, 'update'])->name('caballos.update');

        // Consultas: Crear y editar
        Route::get('/consultas-nueva', [ConsultaController::class, 'create'])->name('consultas.create');
        Route::post('/consultas', [ConsultaController::class, 'store'])->name('consultas.store');
        Route::get('/consultas/{id}/editar', [ConsultaController::class, 'edit'])->name('consultas.edit');
        Route::put('/consultas/{id}', [ConsultaController::class, 'update'])->name('consultas.update');

        // Tratamientos: Prescribir y registrar dosis
        Route::get('/tratamientos-nuevo', [TratamientoController::class, 'create'])->name('tratamientos.create');
        Route::post('/tratamientos', [TratamientoController::class, 'store'])->name('tratamientos.store');
        Route::post('/tratamientos/{id}/dosis', [TratamientoController::class, 'registrarDosis'])->name('tratamientos.dosis');

        // Propietarios: Crear
        Route::get('/propietarios-nuevo', [PropietarioController::class, 'create'])->name('propietarios.create');
        Route::post('/propietarios', [PropietarioController::class, 'store'])->name('propietarios.store');

        // Medicamentos / Stock
        Route::get('/medicamentos', [MedicamentoController::class, 'index'])->name('medicamentos.index');
        Route::get('/medicamentos-nuevo', [MedicamentoController::class, 'create'])->name('medicamentos.create');
        Route::post('/medicamentos', [MedicamentoController::class, 'store'])->name('medicamentos.store');
        Route::get('/medicamentos/{id}/editar', [MedicamentoController::class, 'edit'])->name('medicamentos.edit');
        Route::put('/medicamentos/{id}', [MedicamentoController::class, 'update'])->name('medicamentos.update');
    });

    // Rutas exclusivas del Administrador (Asignar roles y eliminar)
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/usuarios-roles', [UserController::class, 'index'])->name('usuarios.index');
        Route::get('/usuarios/{id}/rol', [UserController::class, 'editRole'])->name('usuarios.edit_role');
        Route::put('/usuarios/{id}/rol', [UserController::class, 'updateRole'])->name('usuarios.update_role');

        Route::delete('/caballos/{id}', [CaballoController::class, 'destroy'])->name('caballos.destroy');
        Route::delete('/consultas/{id}', [ConsultaController::class, 'destroy'])->name('consultas.destroy');
        Route::delete('/medicamentos/{id}', [MedicamentoController::class, 'destroy'])->name('medicamentos.destroy');
    });
});