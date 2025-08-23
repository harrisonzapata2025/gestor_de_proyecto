@extends('layouts.app')

@section('title', 'Control de Ausencias')

@section('actions')
<a href="{{ route('ausencias.create') }}" class="btn btn-primary">
    <i class="fas fa-plus me-2"></i>Nueva Ausencia
</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Registro de Ausencias</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Empleado</th>
                        <th>Tipo</th>
                        <th>Fechas</th>
                        <th>Días</th>
                        <th>Motivo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="7" class="text-center">No se encontraron registros de ausencias</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection