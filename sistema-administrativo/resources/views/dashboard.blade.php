@extends('layouts.app')

@section('title', 'Dashboard - Sistema Administrativo')

@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Estadísticas generales -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Personal
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ \App\Models\Personal::count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Vacaciones Pendientes
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ \App\Models\Vacacion::where('estado', 'pendiente')->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Viáticos Pendientes
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ \App\Models\Viatico::where('estado', 'pendiente')->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-plane fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Votaciones Activas
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ \App\Models\Votacion::where('estado', 'activa')->count() }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-vote-yea fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Vacaciones recientes -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-calendar-alt me-2"></i>
                    Vacaciones Recientes
                </h6>
                <a href="{{ route('vacaciones.index') }}" class="btn btn-sm btn-primary">
                    Ver todas
                </a>
            </div>
            <div class="card-body">
                @php
                    $vacacionesRecientes = \App\Models\Vacacion::with('personal')
                        ->orderBy('created_at', 'desc')
                        ->limit(5)
                        ->get();
                @endphp
                
                @if($vacacionesRecientes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Empleado</th>
                                    <th>Período</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($vacacionesRecientes as $vacacion)
                                <tr>
                                    <td>{{ $vacacion->personal->nombre_completo }}</td>
                                    <td>{{ $vacacion->fecha_desde->format('d/m/Y') }} - {{ $vacacion->fecha_hasta->format('d/m/Y') }}</td>
                                    <td>
                                        @if($vacacion->estado == 'pendiente')
                                            <span class="badge bg-warning">Pendiente</span>
                                        @elseif($vacacion->estado == 'aprobada')
                                            <span class="badge bg-success">Aprobada</span>
                                        @elseif($vacacion->estado == 'rechazada')
                                            <span class="badge bg-danger">Rechazada</span>
                                        @else
                                            <span class="badge bg-info">En Proceso</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center mb-0">No hay vacaciones recientes</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Viáticos recientes -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-plane me-2"></i>
                    Viáticos Recientes
                </h6>
                <a href="{{ route('viaticos.index') }}" class="btn btn-sm btn-primary">
                    Ver todos
                </a>
            </div>
            <div class="card-body">
                @php
                    $viaticosRecientes = \App\Models\Viatico::with('personal')
                        ->orderBy('created_at', 'desc')
                        ->limit(5)
                        ->get();
                @endphp
                
                @if($viaticosRecientes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Empleado</th>
                                    <th>Destino</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($viaticosRecientes as $viatico)
                                <tr>
                                    <td>{{ $viatico->personal->nombre_completo }}</td>
                                    <td>{{ $viatico->destino }}</td>
                                    <td>
                                        @if($viatico->estado == 'pendiente')
                                            <span class="badge bg-warning">Pendiente</span>
                                        @elseif($viatico->estado == 'aprobado')
                                            <span class="badge bg-success">Aprobado</span>
                                        @elseif($viatico->estado == 'rechazado')
                                            <span class="badge bg-danger">Rechazado</span>
                                        @else
                                            <span class="badge bg-info">Liquidado</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center mb-0">No hay viáticos recientes</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Votaciones activas -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-vote-yea me-2"></i>
                    Votaciones Activas
                </h6>
                @if(Auth::user()->canManageVotaciones())
                <a href="{{ route('votaciones.index') }}" class="btn btn-sm btn-primary">
                    Ver todas
                </a>
                @endif
            </div>
            <div class="card-body">
                @php
                    $votacionesActivas = \App\Models\Votacion::where('estado', 'activa')
                        ->orderBy('fecha_fin', 'asc')
                        ->limit(5)
                        ->get();
                @endphp
                
                @if($votacionesActivas->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Título</th>
                                    <th>Fecha Fin</th>
                                    <th>Participación</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($votacionesActivas as $votacion)
                                <tr>
                                    <td>{{ $votacion->titulo }}</td>
                                    <td>{{ $votacion->fecha_fin->format('d/m/Y') }}</td>
                                    <td>{{ $votacion->calcularPorcentajeParticipacion() }}%</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center mb-0">No hay votaciones activas</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Ausencias recientes -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-user-clock me-2"></i>
                    Ausencias Recientes
                </h6>
                <a href="{{ route('ausencias.index') }}" class="btn btn-sm btn-primary">
                    Ver todas
                </a>
            </div>
            <div class="card-body">
                @php
                    $ausenciasRecientes = \App\Models\Ausencia::with('personal')
                        ->orderBy('created_at', 'desc')
                        ->limit(5)
                        ->get();
                @endphp
                
                @if($ausenciasRecientes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Empleado</th>
                                    <th>Tipo</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ausenciasRecientes as $ausencia)
                                <tr>
                                    <td>{{ $ausencia->personal->nombre_completo }}</td>
                                    <td>{{ ucfirst($ausencia->tipo_ausencia) }}</td>
                                    <td>
                                        @if($ausencia->estado == 'pendiente')
                                            <span class="badge bg-warning">Pendiente</span>
                                        @elseif($ausencia->estado == 'aprobada')
                                            <span class="badge bg-success">Aprobada</span>
                                        @else
                                            <span class="badge bg-danger">Rechazada</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center mb-0">No hay ausencias recientes</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Acciones rápidas -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-bolt me-2"></i>
                    Acciones Rápidas
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('vacaciones.create') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-plus me-2"></i>
                            Nueva Vacación
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('viaticos.create') }}" class="btn btn-outline-success w-100">
                            <i class="fas fa-plus me-2"></i>
                            Nuevo Viático
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('ausencias.create') }}" class="btn btn-outline-warning w-100">
                            <i class="fas fa-plus me-2"></i>
                            Nueva Ausencia
                        </a>
                    </div>
                    @if(Auth::user()->canManageVotaciones())
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('votaciones.create') }}" class="btn btn-outline-info w-100">
                            <i class="fas fa-plus me-2"></i>
                            Nueva Votación
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection