@extends('layouts.app')

@section('title', 'Solicitudes de Viáticos')

@section('actions')
<a href="{{ route('viaticos.create') }}" class="btn btn-primary">
    <i class="fas fa-plus me-2"></i>Nueva Solicitud
</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Solicitudes de Viáticos</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Empleado</th>
                        <th>Motivo</th>
                        <th>Destino</th>
                        <th>Fechas</th>
                        <th>Monto</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="7" class="text-center">No se encontraron solicitudes de viáticos</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection