<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParametroController;
use App\Http\Controllers\TipoParametroController;
use App\Http\Controllers\ValorParametroController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\ProfileController;

// Página principal
Route::get('/', fn() => view('welcome'));

// Dashboard (requiere autenticación)
Route::get('/dashboard', fn() => view('dashboard'))->middleware(['auth'])->name('dashboard');

// Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {

    // Tipos de Parámetros
    Route::resource('tipos_parametros', TipoParametroController::class);
    Route::post('/tipos_parametros/{tipoParametro}/valores', [ValorParametroController::class, 'store'])
        ->name('tipos_parametros.valores.store');
    Route::delete('/tipos_parametros/{tipoParametro}/valores/{valorParametro}', [ValorParametroController::class, 'destroy'])
        ->name('tipos_parametros.valores.destroy');

    // Parámetros
    Route::resource('parametros', ParametroController::class);

    // Proyectos
    Route::resource('proyectos', ProyectoController::class);

    // Perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutas de autenticación (login, registro, etc.)
require __DIR__.'/auth.php';