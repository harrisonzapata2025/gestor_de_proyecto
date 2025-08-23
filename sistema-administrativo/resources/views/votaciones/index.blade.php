@extends('layouts.app')

@section('title', 'Sistema de Votación')

@section('actions')
<a href="{{ route('votaciones.create') }}" class="btn btn-primary">
    <i class="fas fa-plus me-2"></i>Nueva Votación
</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Procesos de Votación</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Fecha Inicio</th>
                        <th>Fecha Fin</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="6" class="text-center">No se encontraron procesos de votación</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection