@extends('layouts.app')

@section('title', 'Gestión de Personal - Sistema Administrativo')

@section('page-title', 'Gestión de Personal')

@section('page-actions')
    <a href="{{ route('personal.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>
        Nuevo Personal
    </a>
@endsection

@section('content')
<div class="card shadow">
    <div class="card-header py-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-users me-2"></i>
                    Lista de Personal
                </h6>
            </div>
            <div class="col-md-6">
                <form action="{{ route('personal.buscar') }}" method="GET" class="d-flex">
                    <input type="text" name="q" class="form-control me-2" placeholder="Buscar por nombre, cédula, cargo..." value="{{ $query ?? '' }}">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="card-body">
        @if($personal->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nombre Completo</th>
                            <th>Cédula</th>
                            <th>Cargo</th>
                            <th>Gerencia</th>
                            <th>Unidad</th>
                            <th>Fecha Ingreso</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($personal as $persona)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3">
                                        {{ strtoupper(substr($persona->nombres, 0, 1) . substr($persona->apellidos, 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $persona->nombre_completo }}</strong>
                                        @if($persona->email)
                                            <br><small class="text-muted">{{ $persona->email }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>{{ $persona->cedula }}</td>
                            <td>{{ $persona->cargo }}</td>
                            <td>{{ $persona->gerencia }}</td>
                            <td>{{ $persona->unidad_adscripcion }}</td>
                            <td>{{ $persona->fecha_ingreso->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge bg-success">Activo</span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('personal.show', $persona) }}" class="btn btn-sm btn-outline-info" title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('personal.edit', $persona) }}" class="btn btn-sm btn-outline-warning" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('personal.reporte', $persona) }}" class="btn btn-sm btn-outline-primary" title="Reporte">
                                        <i class="fas fa-file-alt"></i>
                                    </a>
                                    <form action="{{ route('personal.destroy', $persona) }}" method="POST" class="d-inline" onsubmit="return confirmDelete()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Paginación -->
            <div class="d-flex justify-content-center mt-4">
                {{ $personal->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No se encontró personal</h5>
                <p class="text-muted">No hay registros de personal que coincidan con tu búsqueda.</p>
                @if(isset($query))
                    <a href="{{ route('personal.index') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i>
                        Ver todos
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>

<!-- Estadísticas rápidas -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ $personal->total() }}</h4>
                        <small>Total Personal</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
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
                        <h4 class="mb-0">{{ \App\Models\Personal::where('gerencia', 'Tecnologia')->count() }}</h4>
                        <small>Gerencia Tecnología</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-laptop fa-2x"></i>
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
                        <h4 class="mb-0">{{ \App\Models\Personal::where('cargo', 'like', '%Especialista%')->count() }}</h4>
                        <small>Especialistas</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-tie fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0">{{ \App\Models\Personal::where('cargo', 'like', '%Coordinador%')->count() }}</h4>
                        <small>Coordinadores</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-cog fa-2x"></i>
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