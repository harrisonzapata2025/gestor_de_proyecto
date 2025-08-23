@extends('layouts.app')

@section('title', 'Nueva Solicitud de Vacaciones - Sistema Administrativo')

@section('page-title', 'Nueva Solicitud de Vacaciones')

@section('page-actions')
    <a href="{{ route('vacaciones.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>
        Volver
    </a>
@endsection

@section('content')
<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-calendar-plus me-2"></i>
            SOLICITUD DE VACACIONES
        </h6>
    </div>
    <div class="card-body">
        <form action="{{ route('vacaciones.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <!-- Información del Empleado -->
                <div class="col-md-6">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-user me-2"></i>
                        Información del Empleado
                    </h5>
                    
                    <div class="mb-3">
                        <label for="personal_id" class="form-label">Empleado *</label>
                        <select class="form-select @error('personal_id') is-invalid @enderror" 
                                id="personal_id" name="personal_id" required>
                            <option value="">Seleccionar empleado...</option>
                            @foreach($personal as $persona)
                                <option value="{{ $persona->id }}" {{ old('personal_id') == $persona->id ? 'selected' : '' }}>
                                    {{ $persona->nombre_completo }} - {{ $persona->cedula }} - {{ $persona->cargo }}
                                </option>
                            @endforeach
                        </select>
                        @error('personal_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="fecha_solicitud" class="form-label">Fecha de Solicitud *</label>
                            <input type="date" class="form-control @error('fecha_solicitud') is-invalid @enderror" 
                                   id="fecha_solicitud" name="fecha_solicitud" value="{{ old('fecha_solicitud', date('Y-m-d')) }}" required>
                            @error('fecha_solicitud')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="periodo_vacacional" class="form-label">Período Vacacional *</label>
                            <input type="text" class="form-control @error('periodo_vacacional') is-invalid @enderror" 
                                   id="periodo_vacacional" name="periodo_vacacional" value="{{ old('periodo_vacacional') }}" 
                                   placeholder="Ej: 2024-2025" required>
                            @error('periodo_vacacional')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <!-- Período Vacacional -->
                <div class="col-md-6">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-calendar me-2"></i>
                        Período a Disfrutar
                    </h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="fecha_desde" class="form-label">Fecha Desde *</label>
                            <input type="date" class="form-control @error('fecha_desde') is-invalid @enderror" 
                                   id="fecha_desde" name="fecha_desde" value="{{ old('fecha_desde') }}" required>
                            @error('fecha_desde')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="fecha_hasta" class="form-label">Fecha Hasta *</label>
                            <input type="date" class="form-control @error('fecha_hasta') is-invalid @enderror" 
                                   id="fecha_hasta" name="fecha_hasta" value="{{ old('fecha_hasta') }}" required>
                            @error('fecha_hasta')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="total_dias" class="form-label">Total Días a Disfrutar *</label>
                            <input type="number" class="form-control @error('total_dias') is-invalid @enderror" 
                                   id="total_dias" name="total_dias" value="{{ old('total_dias') }}" min="1" required>
                            @error('total_dias')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="fecha_reintegro" class="form-label">Fecha de Reintegro *</label>
                            <input type="date" class="form-control @error('fecha_reintegro') is-invalid @enderror" 
                                   id="fecha_reintegro" name="fecha_reintegro" value="{{ old('fecha_reintegro') }}" required>
                            @error('fecha_reintegro')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            
            <hr>
            
            <!-- Información Adicional -->
            <div class="row">
                <div class="col-md-6">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-calculator me-2"></i>
                        Cálculos y Días
                    </h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="dias_habiles" class="form-label">Días Hábiles *</label>
                            <input type="number" class="form-control @error('dias_habiles') is-invalid @enderror" 
                                   id="dias_habiles" name="dias_habiles" value="{{ old('dias_habiles') }}" min="0" required>
                            @error('dias_habiles')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="cantidad_lunes" class="form-label">Cantidad de Lunes *</label>
                            <input type="number" class="form-control @error('cantidad_lunes') is-invalid @enderror" 
                                   id="cantidad_lunes" name="cantidad_lunes" value="{{ old('cantidad_lunes') }}" min="0" required>
                            @error('cantidad_lunes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="feriados_sabados_domingos" class="form-label">Feriados, Sábados y Domingos *</label>
                        <input type="number" class="form-control @error('feriados_sabados_domingos') is-invalid @enderror" 
                               id="feriados_sabados_domingos" name="feriados_sabados_domingos" 
                               value="{{ old('feriados_sabados_domingos') }}" min="0" required>
                        @error('feriados_sabados_domingos')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-money-bill me-2"></i>
                        Información Económica
                    </h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="adelanto_quincena_1" class="form-label">Adelanto 1ra Quincena</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" class="form-control @error('adelanto_quincena_1') is-invalid @enderror" 
                                       id="adelanto_quincena_1" name="adelanto_quincena_1" value="{{ old('adelanto_quincena_1', 0) }}" min="0">
                            </div>
                            @error('adelanto_quincena_1')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="adelanto_quincena_2" class="form-label">Adelanto 2da Quincena</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" class="form-control @error('adelanto_quincena_2') is-invalid @enderror" 
                                       id="adelanto_quincena_2" name="adelanto_quincena_2" value="{{ old('adelanto_quincena_2', 0) }}" min="0">
                            </div>
                            @error('adelanto_quincena_2')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="prima_profesionalizacion" class="form-label">Prima de Profesionalización</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" class="form-control @error('prima_profesionalizacion') is-invalid @enderror" 
                                       id="prima_profesionalizacion" name="prima_profesionalizacion" 
                                       value="{{ old('prima_profesionalizacion', 0) }}" min="0">
                            </div>
                            @error('prima_profesionalizacion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="otras_primas" class="form-label">Otras Primas</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" class="form-control @error('otras_primas') is-invalid @enderror" 
                                       id="otras_primas" name="otras_primas" value="{{ old('otras_primas', 0) }}" min="0">
                            </div>
                            @error('otras_primas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descuentos" class="form-label">Descuentos</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" class="form-control @error('descuentos') is-invalid @enderror" 
                                   id="descuentos" name="descuentos" value="{{ old('descuentos', 0) }}" min="0">
                        </div>
                        @error('descuentos')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="observaciones" class="form-label">Observaciones</label>
                <textarea class="form-control @error('observaciones') is-invalid @enderror" 
                          id="observaciones" name="observaciones" rows="3">{{ old('observaciones') }}</textarea>
                @error('observaciones')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <hr>
            
            <div class="d-flex justify-content-end">
                <a href="{{ route('vacaciones.index') }}" class="btn btn-secondary me-2">
                    <i class="fas fa-times me-2"></i>
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>
                    Guardar Solicitud
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto-calcular días entre fechas
document.getElementById('fecha_desde').addEventListener('change', calcularDias);
document.getElementById('fecha_hasta').addEventListener('change', calcularDias);

function calcularDias() {
    const fechaDesde = document.getElementById('fecha_desde').value;
    const fechaHasta = document.getElementById('fecha_hasta').value;
    
    if (fechaDesde && fechaHasta) {
        const inicio = new Date(fechaDesde);
        const fin = new Date(fechaHasta);
        const diferencia = Math.ceil((fin - inicio) / (1000 * 60 * 60 * 24)) + 1;
        
        if (diferencia > 0) {
            document.getElementById('total_dias').value = diferencia;
            
            // Calcular fecha de reintegro (día siguiente al último día de vacaciones)
            const fechaReintegro = new Date(fin);
            fechaReintegro.setDate(fechaReintegro.getDate() + 1);
            document.getElementById('fecha_reintegro').value = fechaReintegro.toISOString().split('T')[0];
        }
    }
}

// Auto-calcular total
function calcularTotal() {
    const primaProf = parseFloat(document.getElementById('prima_profesionalizacion').value) || 0;
    const otrasPrimas = parseFloat(document.getElementById('otras_primas').value) || 0;
    const descuentos = parseFloat(document.getElementById('descuentos').value) || 0;
    
    const total = primaProf + otrasPrimas - descuentos;
    console.log('Total calculado: $' + total.toFixed(2));
}

document.getElementById('prima_profesionalizacion').addEventListener('input', calcularTotal);
document.getElementById('otras_primas').addEventListener('input', calcularTotal);
document.getElementById('descuentos').addEventListener('input', calcularTotal);
</script>
@endpush