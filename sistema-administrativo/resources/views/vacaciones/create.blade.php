@extends('layouts.app')

@section('title', 'Nueva Solicitud de Vacaciones')

@section('actions')
<a href="{{ route('vacaciones.index') }}" class="btn btn-secondary">
    <i class="fas fa-arrow-left me-2"></i>Volver
</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">SOLICITUD DE VACACIONES</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('vacaciones.store') }}" method="POST">
            @csrf
            
            <!-- Información del Empleado -->
            <div class="row mb-4">
                <div class="col-12">
                    <h6 class="text-primary">INFORMACIÓN DEL EMPLEADO</h6>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="empleado_id" class="form-label">Empleado *</label>
                        <select class="form-select @error('empleado_id') is-invalid @enderror" id="empleado_id" name="empleado_id" required>
                            <option value="">Seleccione un empleado</option>
                            @foreach($empleados as $empleado)
                                <option value="{{ $empleado->id }}" {{ old('empleado_id') == $empleado->id ? 'selected' : '' }}>
                                    {{ $empleado->nombre_completo }} - {{ $empleado->cedula }}
                                </option>
                            @endforeach
                        </select>
                        @error('empleado_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="periodo_vacacional" class="form-label">Período Vacacional *</label>
                        <input type="text" class="form-control @error('periodo_vacacional') is-invalid @enderror" 
                               id="periodo_vacacional" name="periodo_vacacional" value="{{ old('periodo_vacacional') }}" 
                               placeholder="Ej: 2023-2024" required>
                        @error('periodo_vacacional')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Período Vacacional -->
            <div class="row mb-4">
                <div class="col-12">
                    <h6 class="text-primary">PERÍODO VACACIONAL SOLICITADO</h6>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="fecha_desde" class="form-label">Desde *</label>
                        <input type="date" class="form-control @error('fecha_desde') is-invalid @enderror" 
                               id="fecha_desde" name="fecha_desde" value="{{ old('fecha_desde') }}" required>
                        @error('fecha_desde')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="fecha_hasta" class="form-label">Hasta *</label>
                        <input type="date" class="form-control @error('fecha_hasta') is-invalid @enderror" 
                               id="fecha_hasta" name="fecha_hasta" value="{{ old('fecha_hasta') }}" required>
                        @error('fecha_hasta')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="total_dias" class="form-label">Total Días *</label>
                        <input type="number" class="form-control @error('total_dias') is-invalid @enderror" 
                               id="total_dias" name="total_dias" value="{{ old('total_dias') }}" min="1" required>
                        @error('total_dias')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="fecha_reintegro" class="form-label">Fecha de Reintegro *</label>
                        <input type="date" class="form-control @error('fecha_reintegro') is-invalid @enderror" 
                               id="fecha_reintegro" name="fecha_reintegro" value="{{ old('fecha_reintegro') }}" required>
                        @error('fecha_reintegro')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Información Financiera -->
            <div class="row mb-4">
                <div class="col-12">
                    <h6 class="text-primary">INFORMACIÓN FINANCIERA</h6>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="sueldo_actual" class="form-label">Sueldo Actual *</label>
                        <input type="number" step="0.01" class="form-control @error('sueldo_actual') is-invalid @enderror" 
                               id="sueldo_actual" name="sueldo_actual" value="{{ old('sueldo_actual') }}" required>
                        @error('sueldo_actual')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="adelanto_quincena_1" class="form-label">Adelanto 1ra Quincena</label>
                        <input type="number" step="0.01" class="form-control @error('adelanto_quincena_1') is-invalid @enderror" 
                               id="adelanto_quincena_1" name="adelanto_quincena_1" value="{{ old('adelanto_quincena_1', 0) }}">
                        @error('adelanto_quincena_1')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="adelanto_quincena_2" class="form-label">Adelanto 2da Quincena</label>
                        <input type="number" step="0.01" class="form-control @error('adelanto_quincena_2') is-invalid @enderror" 
                               id="adelanto_quincena_2" name="adelanto_quincena_2" value="{{ old('adelanto_quincena_2', 0) }}">
                        @error('adelanto_quincena_2')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Cálculos -->
            <div class="row mb-4">
                <div class="col-12">
                    <h6 class="text-primary">CÁLCULOS</h6>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="dias_habiles" class="form-label">Días Hábiles *</label>
                        <input type="number" class="form-control @error('dias_habiles') is-invalid @enderror" 
                               id="dias_habiles" name="dias_habiles" value="{{ old('dias_habiles') }}" min="1" required>
                        @error('dias_habiles')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="cantidad_lunes" class="form-label">Cantidad de Lunes *</label>
                        <input type="number" class="form-control @error('cantidad_lunes') is-invalid @enderror" 
                               id="cantidad_lunes" name="cantidad_lunes" value="{{ old('cantidad_lunes', 0) }}" min="0" required>
                        @error('cantidad_lunes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="feriados_sabados_domingos" class="form-label">Feriados, Sábados y Domingos *</label>
                        <input type="number" class="form-control @error('feriados_sabados_domingos') is-invalid @enderror" 
                               id="feriados_sabados_domingos" name="feriados_sabados_domingos" value="{{ old('feriados_sabados_domingos', 0) }}" min="0" required>
                        @error('feriados_sabados_domingos')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="prima_profesionalizacion" class="form-label">Prima de Profesionalización</label>
                        <input type="number" step="0.01" class="form-control @error('prima_profesionalizacion') is-invalid @enderror" 
                               id="prima_profesionalizacion" name="prima_profesionalizacion" value="{{ old('prima_profesionalizacion', 0) }}">
                        @error('prima_profesionalizacion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Otros Montos -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="otras_primas" class="form-label">Otras Primas</label>
                        <input type="number" step="0.01" class="form-control @error('otras_primas') is-invalid @enderror" 
                               id="otras_primas" name="otras_primas" value="{{ old('otras_primas', 0) }}">
                        @error('otras_primas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="descuentos" class="form-label">Descuentos</label>
                        <input type="number" step="0.01" class="form-control @error('descuentos') is-invalid @enderror" 
                               id="descuentos" name="descuentos" value="{{ old('descuentos', 0) }}">
                        @error('descuentos')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Observaciones -->
            <div class="mb-4">
                <label for="observaciones" class="form-label">Observaciones</label>
                <textarea class="form-control @error('observaciones') is-invalid @enderror" 
                          id="observaciones" name="observaciones" rows="3">{{ old('observaciones') }}</textarea>
                @error('observaciones')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Guardar Solicitud
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-calcular días entre fechas
    const fechaDesde = document.getElementById('fecha_desde');
    const fechaHasta = document.getElementById('fecha_hasta');
    const totalDias = document.getElementById('total_dias');

    function calcularDias() {
        if (fechaDesde.value && fechaHasta.value) {
            const desde = new Date(fechaDesde.value);
            const hasta = new Date(fechaHasta.value);
            const diffTime = Math.abs(hasta - desde);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            totalDias.value = diffDays;
        }
    }

    fechaDesde.addEventListener('change', calcularDias);
    fechaHasta.addEventListener('change', calcularDias);
});
</script>
@endpush