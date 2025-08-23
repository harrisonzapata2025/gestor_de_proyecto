@extends('layouts.app')

@section('title', 'Solicitudes de Vacaciones')

@section('actions')
<a href="{{ route('vacaciones.create') }}" class="btn btn-primary">
    <i class="fas fa-plus me-2"></i>Nueva Solicitud
</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col-md-6">
                <h5 class="mb-0">Solicitudes de Vacaciones</h5>
            </div>
            <div class="col-md-6">
                <form class="d-flex" method="GET" action="{{ route('vacaciones.index') }}">
                    <select class="form-select me-2" name="estado">
                        <option value="">Todos los estados</option>
                        <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="aprobada" {{ request('estado') == 'aprobada' ? 'selected' : '' }}>Aprobada</option>
                        <option value="rechazada" {{ request('estado') == 'rechazada' ? 'selected' : '' }}>Rechazada</option>
                    </select>
                    <button class="btn btn-outline-primary" type="submit">Filtrar</button>
                </form>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Empleado</th>
                        <th>Período</th>
                        <th>Desde</th>
                        <th>Hasta</th>
                        <th>Días</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vacaciones as $vacacion)
                    <tr>
                        <td>{{ $vacacion->empleado->nombre_completo }}</td>
                        <td>{{ $vacacion->periodo_vacacional }}</td>
                        <td>{{ $vacacion->fecha_desde->format('d/m/Y') }}</td>
                        <td>{{ $vacacion->fecha_hasta->format('d/m/Y') }}</td>
                        <td>{{ $vacacion->total_dias }}</td>
                        <td>${{ number_format($vacacion->total, 2) }}</td>
                        <td>
                            @if($vacacion->estado === 'pendiente')
                                <span class="badge bg-warning">Pendiente</span>
                            @elseif($vacacion->estado === 'aprobada')
                                <span class="badge bg-success">Aprobada</span>
                            @else
                                <span class="badge bg-danger">Rechazada</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('vacaciones.show', $vacacion) }}" class="btn btn-sm btn-info" title="Ver">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('vacaciones.pdf', $vacacion) }}" class="btn btn-sm btn-secondary" title="PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                                @if($vacacion->estado === 'pendiente')
                                    <form action="{{ route('vacaciones.approve', $vacacion) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success" title="Aprobar" onclick="return confirm('¿Aprobar esta solicitud?')">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('vacaciones.reject', $vacacion) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Rechazar" onclick="return confirm('¿Rechazar esta solicitud?')">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('vacaciones.edit', $vacacion) }}" class="btn btn-sm btn-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('vacaciones.destroy', $vacacion) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Está seguro de eliminar esta solicitud?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">No se encontraron solicitudes de vacaciones</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center">
            {{ $vacaciones->links() }}
        </div>
    </div>
</div>
@endsection