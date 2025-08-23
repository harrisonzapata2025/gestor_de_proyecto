@extends('layouts.app')

@section('title', 'Gestión de Vacaciones - Sistema Administrativo')

@section('page-title', 'Gestión de Vacaciones')

@section('page-actions')
    <a href="{{ route('vacaciones.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>
        Nueva Solicitud
    </a>
@endsection

@section('content')
<div class="card shadow">
    <div class="card-header py-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-calendar-alt me-2"></i>
                    Solicitudes de Vacaciones
                </h6>
            </div>
            <div class="col-md-6">
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-primary" onclick="filtrarPorEstado('todas')">Todas</button>
                    <button type="button" class="btn btn-outline-warning" onclick="filtrarPorEstado('pendiente')">Pendientes</button>
                    <button type="button" class="btn btn-outline-success" onclick="filtrarPorEstado('aprobada')">Aprobadas</button>
                    <button type="button" class="btn btn-outline-danger" onclick="filtrarPorEstado('rechazada')">Rechazadas</button>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        @if($vacaciones->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Empleado</th>
                            <th>Período</th>
                            <th>Fecha Desde</th>
                            <th>Fecha Hasta</th>
                            <th>Total Días</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vacaciones as $vacacion)
                        <tr class="fila-vacacion" data-estado="{{ $vacacion->estado }}">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3">
                                        {{ strtoupper(substr($vacacion->personal->nombres, 0, 1) . substr($vacacion->personal->apellidos, 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $vacacion->personal->nombre_completo }}</strong>
                                        <br><small class="text-muted">{{ $vacacion->personal->cargo }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $vacacion->periodo_vacacional }}</td>
                            <td>{{ $vacacion->fecha_desde->format('d/m/Y') }}</td>
                            <td>{{ $vacacion->fecha_hasta->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge bg-info">{{ $vacacion->total_dias }} días</span>
                            </td>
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
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('vacaciones.show', $vacacion) }}" class="btn btn-sm btn-outline-info" title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($vacacion->estado == 'pendiente')
                                        <a href="{{ route('vacaciones.edit', $vacacion) }}" class="btn btn-sm btn-outline-warning" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('vacaciones.imprimir', $vacacion) }}" class="btn btn-sm btn-outline-primary" title="Imprimir" target="_blank">
                                        <i class="fas fa-print"></i>
                                    </a>
                                    @if($vacacion->estado == 'pendiente')
                                        <form action="{{ route('vacaciones.destroy', $vacacion) }}" method="POST" class="d-inline" onsubmit="return confirmDelete()">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Paginación -->
            <div class="d-flex justify-content-center mt-4">
                {{ $vacaciones->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No hay solicitudes de vacaciones</h5>
                <p class="text-muted">No se encontraron solicitudes de vacaciones en el sistema.</p>
                <a href="{{ route('vacaciones.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>
                    Crear Primera Solicitud
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Estadísticas de vacaciones -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ \App\Models\Vacacion::where('estado', 'pendiente')->count() }}</h4>
                        <small>Pendientes</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ \App\Models\Vacacion::where('estado', 'aprobada')->count() }}</h4>
                        <small>Aprobadas</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ \App\Models\Vacacion::where('estado', 'rechazada')->count() }}</h4>
                        <small>Rechazadas</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-times-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ \App\Models\Vacacion::where('estado', 'en_proceso')->count() }}</h4>
                        <small>En Proceso</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-spinner fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.avatar-sm {
    width: 40px;
    height: 40px;
    font-size: 14px;
    font-weight: bold;
}
</style>
@endpush

@push('scripts')
<script>
function filtrarPorEstado(estado) {
    const filas = document.querySelectorAll('.fila-vacacion');
    
    filas.forEach(fila => {
        if (estado === 'todas' || fila.dataset.estado === estado) {
            fila.style.display = '';
        } else {
            fila.style.display = 'none';
        }
    });
    
    // Actualizar botones activos
    document.querySelectorAll('.btn-group .btn').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.classList.add('active');
}
</script>
@endpush