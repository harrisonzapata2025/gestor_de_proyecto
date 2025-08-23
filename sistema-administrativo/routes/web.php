<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\VacacionController;
use App\Http\Controllers\ViaticoController;
use App\Http\Controllers\VotacionController;
use App\Http\Controllers\AusenciaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Rutas para Empleados
Route::resource('empleados', EmpleadoController::class);

// Rutas para Vacaciones
Route::resource('vacaciones', VacacionController::class);
Route::get('vacaciones/{vacacion}/pdf', [VacacionController::class, 'generatePdf'])->name('vacaciones.pdf');
Route::patch('vacaciones/{vacacion}/approve', [VacacionController::class, 'approve'])->name('vacaciones.approve');
Route::patch('vacaciones/{vacacion}/reject', [VacacionController::class, 'reject'])->name('vacaciones.reject');

// Rutas para Viáticos
Route::resource('viaticos', ViaticoController::class);

// Rutas para Votaciones
Route::resource('votaciones', VotacionController::class);
Route::get('votaciones/{votacion}/votar', [VotacionController::class, 'votar'])->name('votaciones.votar');
Route::post('votaciones/{votacion}/emitir-voto', [VotacionController::class, 'emitirVoto'])->name('votaciones.emitir-voto');

// Rutas para Ausencias
Route::resource('ausencias', AusenciaController::class);

// Dashboard optimizado
Route::get('/dashboard', function () {
    // Usar consultas optimizadas con cache
    $totalEmpleados = cache()->remember('total_empleados', 300, function () {
        return \App\Models\Empleado::count();
    });
    
    $vacacionesPendientes = cache()->remember('vacaciones_pendientes', 300, function () {
        return \App\Models\Vacacion::where('estado', 'pendiente')->count();
    });
    
    $viaticosPendientes = cache()->remember('viaticos_pendientes', 300, function () {
        return \App\Models\Viatico::where('estado', 'pendiente')->count();
    });
    
    $votacionesActivas = cache()->remember('votaciones_activas', 300, function () {
        return \App\Models\Votacion::where('estado', 'activa')->count();
    });
    
    return view('dashboard', compact('totalEmpleados', 'vacacionesPendientes', 'viaticosPendientes', 'votacionesActivas'));
})->name('dashboard');
