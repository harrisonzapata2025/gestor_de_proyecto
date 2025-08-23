@extends('layouts.app')

@section('title', 'Gestión de Personal')

@section('actions')
<a href="{{ route('empleados.create') }}" class="btn btn-primary">
    <i class="fas fa-plus me-2"></i>Nuevo Empleado
</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col-md-6">
                <h5 class="mb-0">Lista de Empleados</h5>
            </div>
            <div class="col-md-6">
                <form class="d-flex" method="GET" action="{{ route('empleados.index') }}">
                    <input class="form-control me-2" type="search" name="search" placeholder="Buscar por nombre, cédula o cargo..." value="{{ request('search') }}">
                    <button class="btn btn-outline-primary" type="submit">Buscar</button>
                </form>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Cédula</th>
                        <th>Nombre Completo</th>
                        <th>Cargo</th>
                        <th>Gerencia</th>
                        <th>Extensión</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($empleados as $empleado)
                    <tr>
                        <td>{{ $empleado->cedula }}</td>
                        <td>{{ $empleado->nombre_completo }}</td>
                        <td>{{ $empleado->cargo }}</td>
                        <td>{{ $empleado->gerencia }}</td>
                        <td>{{ $empleado->extension ?? 'N/A' }}</td>
                        <td>
                            <span class="badge bg-{{ $empleado->estado === 'activo' ? 'success' : 'danger' }}">
                                {{ ucfirst($empleado->estado) }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('empleados.show', $empleado) }}" class="btn btn-sm btn-info" title="Ver">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('empleados.edit', $empleado) }}" class="btn btn-sm btn-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('empleados.destroy', $empleado) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Está seguro de eliminar este empleado?')">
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
                        <td colspan="7" class="text-center">No se encontraron empleados</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center">
            {{ $empleados->links() }}
        </div>
    </div>
</div>
@endsection