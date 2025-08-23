@extends('layouts.app')

@section('title', 'Detalles de Solicitud de Vacaciones')

@section('actions')
<a href="{{ route('vacaciones.index') }}" class="btn btn-secondary">
    <i class="fas fa-arrow-left me-2"></i>Volver
</a>
<a href="{{ route('vacaciones.pdf', $vacacion) }}" class="btn btn-info">
    <i class="fas fa-file-pdf me-2"></i>Generar PDF
</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">SOLICITUD DE VACACIONES</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6 class="text-primary">INFORMACIÓN DEL EMPLEADO</h6>
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Empleado:</strong></td>
                        <td>{{ $vacacion->empleado->nombre_completo }}</td>
                    </tr>
                    <tr>
                        <td><strong>Cédula:</strong></td>
                        <td>{{ $vacacion->empleado->cedula }}</td>
                    </tr>
                    <tr>
                        <td><strong>Cargo:</strong></td>
                        <td>{{ $vacacion->empleado->cargo }}</td>
                    </tr>
                    <tr>
                        <td><strong>Gerencia:</strong></td>
                        <td>{{ $vacacion->empleado->gerencia }}</td>
                    </tr>
                    <tr>
                        <td><strong>Unidad de Adscripción:</strong></td>
                        <td>{{ $vacacion->empleado->unidad_adscripcion }}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="text-primary">PERÍODO VACACIONAL</h6>
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Período:</strong></td>
                        <td>{{ $vacacion->periodo_vacacional }}</td>
                    </tr>
                    <tr>
                        <td><strong>Desde:</strong></td>
                        <td>{{ $vacacion->fecha_desde->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Hasta:</strong></td>
                        <td>{{ $vacacion->fecha_hasta->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Total Días:</strong></td>
                        <td>{{ $vacacion->total_dias }}</td>
                    </tr>
                    <tr>
                        <td><strong>Fecha de Reintegro:</strong></td>
                        <td>{{ $vacacion->fecha_reintegro->format('d/m/Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6">
                <h6 class="text-primary">INFORMACIÓN FINANCIERA</h6>
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Sueldo Actual:</strong></td>
                        <td>${{ number_format($vacacion->sueldo_actual, 2) }}</td>
                    </tr>
                    <tr>
                        <td><strong>Adelanto 1ra Quincena:</strong></td>
                        <td>${{ number_format($vacacion->adelanto_quincena_1, 2) }}</td>
                    </tr>
                    <tr>
                        <td><strong>Adelanto 2da Quincena:</strong></td>
                        <td>${{ number_format($vacacion->adelanto_quincena_2, 2) }}</td>
                    </tr>
                    <tr>
                        <td><strong>Prima de Profesionalización:</strong></td>
                        <td>${{ number_format($vacacion->prima_profesionalizacion, 2) }}</td>
                    </tr>
                    <tr>
                        <td><strong>Otras Primas:</strong></td>
                        <td>${{ number_format($vacacion->otras_primas, 2) }}</td>
                    </tr>
                    <tr>
                        <td><strong>Descuentos:</strong></td>
                        <td>${{ number_format($vacacion->descuentos, 2) }}</td>
                    </tr>
                    <tr class="table-primary">
                        <td><strong>TOTAL:</strong></td>
                        <td><strong>${{ number_format($vacacion->total, 2) }}</strong></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="text-primary">CÁLCULOS</h6>
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Días Hábiles:</strong></td>
                        <td>{{ $vacacion->dias_habiles }}</td>
                    </tr>
                    <tr>
                        <td><strong>Cantidad de Lunes:</strong></td>
                        <td>{{ $vacacion->cantidad_lunes }}</td>
                    </tr>
                    <tr>
                        <td><strong>Feriados, Sábados y Domingos:</strong></td>
                        <td>{{ $vacacion->feriados_sabados_domingos }}</td>
                    </tr>
                </table>

                <h6 class="text-primary mt-4">ESTADO</h6>
                <div class="mb-3">
                    @if($vacacion->estado === 'pendiente')
                        <span class="badge bg-warning fs-6">Pendiente</span>
                    @elseif($vacacion->estado === 'aprobada')
                        <span class="badge bg-success fs-6">Aprobada</span>
                    @else
                        <span class="badge bg-danger fs-6">Rechazada</span>
                    @endif
                </div>

                @if($vacacion->observaciones)
                <h6 class="text-primary">OBSERVACIONES</h6>
                <p>{{ $vacacion->observaciones }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection