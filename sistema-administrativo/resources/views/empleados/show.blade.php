@extends('layouts.app')

@section('title', 'Detalles del Empleado')

@section('actions')
<a href="{{ route('empleados.index') }}" class="btn btn-secondary">
    <i class="fas fa-arrow-left me-2"></i>Volver
</a>
<a href="{{ route('empleados.edit', $empleado) }}" class="btn btn-warning">
    <i class="fas fa-edit me-2"></i>Editar
</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Información del Empleado</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6 class="text-primary">Datos Personales</h6>
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Cédula:</strong></td>
                        <td>{{ $empleado->cedula }}</td>
                    </tr>
                    <tr>
                        <td><strong>Nombres:</strong></td>
                        <td>{{ $empleado->nombres }}</td>
                    </tr>
                    <tr>
                        <td><strong>Apellidos:</strong></td>
                        <td>{{ $empleado->apellidos }}</td>
                    </tr>
                    <tr>
                        <td><strong>Email:</strong></td>
                        <td>{{ $empleado->email }}</td>
                    </tr>
                    <tr>
                        <td><strong>Teléfono:</strong></td>
                        <td>{{ $empleado->telefono ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Fecha de Nacimiento:</strong></td>
                        <td>{{ $empleado->fecha_nacimiento ? $empleado->fecha_nacimiento->format('d/m/Y') : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Dirección:</strong></td>
                        <td>{{ $empleado->direccion ?? 'N/A' }}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="text-primary">Datos Laborales</h6>
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Cargo:</strong></td>
                        <td>{{ $empleado->cargo }}</td>
                    </tr>
                    <tr>
                        <td><strong>Extensión:</strong></td>
                        <td>{{ $empleado->extension ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Gerencia:</strong></td>
                        <td>{{ $empleado->gerencia }}</td>
                    </tr>
                    <tr>
                        <td><strong>Unidad de Adscripción:</strong></td>
                        <td>{{ $empleado->unidad_adscripcion }}</td>
                    </tr>
                    <tr>
                        <td><strong>Fecha de Ingreso:</strong></td>
                        <td>{{ $empleado->fecha_ingreso->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Sueldo Actual:</strong></td>
                        <td>${{ number_format($empleado->sueldo_actual, 2) }}</td>
                    </tr>
                    <tr>
                        <td><strong>Estado:</strong></td>
                        <td>
                            <span class="badge bg-{{ $empleado->estado === 'activo' ? 'success' : 'danger' }}">
                                {{ ucfirst($empleado->estado) }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection