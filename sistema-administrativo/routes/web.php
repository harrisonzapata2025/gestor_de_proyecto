<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonalController;
use App\Http\Controllers\VacacionController;
use App\Http\Controllers\ViaticoController;
use App\Http\Controllers\VotacionController;
use App\Http\Controllers\AusenciaController;

// Ruta principal
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Rutas de autenticación
Auth::routes();

// Rutas protegidas
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Gestión de Personal (Solo coordinadores y admin)
    Route::middleware(['can:manage-personal'])->group(function () {
        Route::resource('personal', PersonalController::class);
        Route::get('/personal/{personal}/reporte', [PersonalController::class, 'reporte'])->name('personal.reporte');
    });

    // Vacaciones
    Route::resource('vacaciones', VacacionController::class);
    Route::get('/vacaciones/{vacacion}/imprimir', [VacacionController::class, 'imprimir'])->name('vacaciones.imprimir');
    Route::post('/vacaciones/{vacacion}/aprobar', [VacacionController::class, 'aprobar'])->name('vacaciones.aprobar');
    Route::post('/vacaciones/{vacacion}/rechazar', [VacacionController::class, 'rechazar'])->name('vacaciones.rechazar');
    
    // Viáticos
    Route::resource('viaticos', ViaticoController::class);
    Route::get('/viaticos/{viatico}/imprimir', [ViaticoController::class, 'imprimir'])->name('viaticos.imprimir');
    Route::post('/viaticos/{viatico}/aprobar', [ViaticoController::class, 'aprobar'])->name('viaticos.aprobar');
    Route::post('/viaticos/{viatico}/rechazar', [ViaticoController::class, 'rechazar'])->name('viaticos.rechazar');

    // Votaciones (Solo coordinadores y admin)
    Route::middleware(['can:manage-votaciones'])->group(function () {
        Route::resource('votaciones', VotacionController::class);
        Route::get('/votaciones/{votacion}/resultados', [VotacionController::class, 'resultados'])->name('votaciones.resultados');
        Route::get('/votaciones/{votacion}/lista-votantes', [VotacionController::class, 'listaVotantes'])->name('votaciones.lista-votantes');
        Route::post('/votaciones/{votacion}/agregar-votantes', [VotacionController::class, 'agregarVotantes'])->name('votaciones.agregar-votantes');
    });

    // Votación para usuarios
    Route::get('/votar/{votacion}', [VotacionController::class, 'votar'])->name('votaciones.votar');
    Route::post('/votar/{votacion}', [VotacionController::class, 'procesarVoto'])->name('votaciones.procesar-voto');

    // Ausencias
    Route::resource('ausencias', AusenciaController::class);
    Route::post('/ausencias/{ausencia}/aprobar', [AusenciaController::class, 'aprobar'])->name('ausencias.aprobar');
    Route::post('/ausencias/{ausencia}/rechazar', [AusenciaController::class, 'rechazar'])->name('ausencias.rechazar');
    Route::post('/ausencias/{ausencia}/justificar', [AusenciaController::class, 'justificar'])->name('ausencias.justificar');

    // Reportes
    Route::get('/reportes', function () {
        return view('reportes.index');
    })->name('reportes.index');

    Route::get('/reportes/personal', function () {
        return view('reportes.personal');
    })->name('reportes.personal');

    Route::get('/reportes/vacaciones', function () {
        return view('reportes.vacaciones');
    })->name('reportes.vacaciones');

    Route::get('/reportes/viaticos', function () {
        return view('reportes.viaticos');
    })->name('reportes.viaticos');

    Route::get('/reportes/votaciones', function () {
        return view('reportes.votaciones');
    })->name('reportes.votaciones');

    Route::get('/reportes/ausencias', function () {
        return view('reportes.ausencias');
    })->name('reportes.ausencias');
});
