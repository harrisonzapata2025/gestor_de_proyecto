@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Empleados</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalEmpleados }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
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
                            Vacaciones Pendientes</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $vacacionesPendientes }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-umbrella-beach fa-2x text-gray-300"></i>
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
                            Viáticos Pendientes</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $viaticosPendientes }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-plane fa-2x text-gray-300"></i>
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
                            Votaciones Activas</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $votacionesActivas }}</div>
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
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Acciones Rápidas</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('empleados.create') }}" class="btn btn-primary btn-block w-100">
                            <i class="fas fa-plus me-2"></i>Nuevo Empleado
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('vacaciones.create') }}" class="btn btn-warning btn-block w-100">
                            <i class="fas fa-plus me-2"></i>Nueva Vacación
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('viaticos.create') }}" class="btn btn-info btn-block w-100">
                            <i class="fas fa-plus me-2"></i>Nuevo Viático
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('votaciones.create') }}" class="btn btn-success btn-block w-100">
                            <i class="fas fa-plus me-2"></i>Nueva Votación
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Enlaces Útiles</h6>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <a href="{{ route('empleados.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-users me-2"></i>Gestionar Personal
                    </a>
                    <a href="{{ route('vacaciones.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-umbrella-beach me-2"></i>Solicitudes de Vacaciones
                    </a>
                    <a href="{{ route('viaticos.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-plane me-2"></i>Solicitudes de Viáticos
                    </a>
                    <a href="{{ route('votaciones.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-vote-yea me-2"></i>Procesos de Votación
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<style>
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}
.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}
.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}
.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}
.text-gray-300 {
    color: #dddfeb !important;
}
.text-gray-800 {
    color: #5a5c69 !important;
}
</style>