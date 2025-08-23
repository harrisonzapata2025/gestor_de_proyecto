@extends('layouts.app')

@section('title', 'Nuevo Personal - Sistema Administrativo')

@section('page-title', 'Nuevo Personal')

@section('page-actions')
    <a href="{{ route('personal.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>
        Volver
    </a>
@endsection

@section('content')
<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-user-plus me-2"></i>
            Registrar Nuevo Personal
        </h6>
    </div>
    <div class="card-body">
        <form action="{{ route('personal.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <!-- Datos Personales -->
                <div class="col-md-6">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-user me-2"></i>
                        Datos Personales
                    </h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="apellidos" class="form-label">Apellidos *</label>
                            <input type="text" class="form-control @error('apellidos') is-invalid @enderror" 
                                   id="apellidos" name="apellidos" value="{{ old('apellidos') }}" required>
                            @error('apellidos')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="nombres" class="form-label">Nombres *</label>
                            <input type="text" class="form-control @error('nombres') is-invalid @enderror" 
                                   id="nombres" name="nombres" value="{{ old('nombres') }}" required>
                            @error('nombres')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="cedula" class="form-label">Cédula *</label>
                            <input type="text" class="form-control @error('cedula') is-invalid @enderror" 
                                   id="cedula" name="cedula" value="{{ old('cedula') }}" required>
                            @error('cedula')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                            <input type="date" class="form-control @error('fecha_nacimiento') is-invalid @enderror" 
                                   id="fecha_nacimiento" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}">
                            @error('fecha_nacimiento')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="estado_civil" class="form-label">Estado Civil</label>
                            <select class="form-select @error('estado_civil') is-invalid @enderror" 
                                    id="estado_civil" name="estado_civil">
                                <option value="">Seleccionar...</option>
                                <option value="Soltero" {{ old('estado_civil') == 'Soltero' ? 'selected' : '' }}>Soltero</option>
                                <option value="Casado" {{ old('estado_civil') == 'Casado' ? 'selected' : '' }}>Casado</option>
                                <option value="Divorciado" {{ old('estado_civil') == 'Divorciado' ? 'selected' : '' }}>Divorciado</option>
                                <option value="Viudo" {{ old('estado_civil') == 'Viudo' ? 'selected' : '' }}>Viudo</option>
                            </select>
                            @error('estado_civil')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="tipo_sangre" class="form-label">Tipo de Sangre</label>
                            <select class="form-select @error('tipo_sangre') is-invalid @enderror" 
                                    id="tipo_sangre" name="tipo_sangre">
                                <option value="">Seleccionar...</option>
                                <option value="A+" {{ old('tipo_sangre') == 'A+' ? 'selected' : '' }}>A+</option>
                                <option value="A-" {{ old('tipo_sangre') == 'A-' ? 'selected' : '' }}>A-</option>
                                <option value="B+" {{ old('tipo_sangre') == 'B+' ? 'selected' : '' }}>B+</option>
                                <option value="B-" {{ old('tipo_sangre') == 'B-' ? 'selected' : '' }}>B-</option>
                                <option value="AB+" {{ old('tipo_sangre') == 'AB+' ? 'selected' : '' }}>AB+</option>
                                <option value="AB-" {{ old('tipo_sangre') == 'AB-' ? 'selected' : '' }}>AB-</option>
                                <option value="O+" {{ old('tipo_sangre') == 'O+' ? 'selected' : '' }}>O+</option>
                                <option value="O-" {{ old('tipo_sangre') == 'O-' ? 'selected' : '' }}>O-</option>
                            </select>
                            @error('tipo_sangre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="direccion" class="form-label">Dirección</label>
                        <textarea class="form-control @error('direccion') is-invalid @enderror" 
                                  id="direccion" name="direccion" rows="2">{{ old('direccion') }}</textarea>
                        @error('direccion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text" class="form-control @error('telefono') is-invalid @enderror" 
                                   id="telefono" name="telefono" value="{{ old('telefono') }}">
                            @error('telefono')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="emergencia_contacto" class="form-label">Contacto de Emergencia</label>
                            <input type="text" class="form-control @error('emergencia_contacto') is-invalid @enderror" 
                                   id="emergencia_contacto" name="emergencia_contacto" value="{{ old('emergencia_contacto') }}">
                            @error('emergencia_contacto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="emergencia_telefono" class="form-label">Teléfono de Emergencia</label>
                            <input type="text" class="form-control @error('emergencia_telefono') is-invalid @enderror" 
                                   id="emergencia_telefono" name="emergencia_telefono" value="{{ old('emergencia_telefono') }}">
                            @error('emergencia_telefono')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <!-- Datos Laborales -->
                <div class="col-md-6">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-briefcase me-2"></i>
                        Datos Laborales
                    </h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="cargo" class="form-label">Cargo *</label>
                            <input type="text" class="form-control @error('cargo') is-invalid @enderror" 
                                   id="cargo" name="cargo" value="{{ old('cargo') }}" required>
                            @error('cargo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="extension" class="form-label">Extensión</label>
                            <input type="text" class="form-control @error('extension') is-invalid @enderror" 
                                   id="extension" name="extension" value="{{ old('extension') }}">
                            @error('extension')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="gerencia" class="form-label">Gerencia *</label>
                            <select class="form-select @error('gerencia') is-invalid @enderror" 
                                    id="gerencia" name="gerencia" required>
                                <option value="">Seleccionar...</option>
                                <option value="Tecnologia" {{ old('gerencia') == 'Tecnologia' ? 'selected' : '' }}>Tecnología</option>
                                <option value="Administracion" {{ old('gerencia') == 'Administracion' ? 'selected' : '' }}>Administración</option>
                                <option value="Recursos Humanos" {{ old('gerencia') == 'Recursos Humanos' ? 'selected' : '' }}>Recursos Humanos</option>
                                <option value="Finanzas" {{ old('gerencia') == 'Finanzas' ? 'selected' : '' }}>Finanzas</option>
                                <option value="Operaciones" {{ old('gerencia') == 'Operaciones' ? 'selected' : '' }}>Operaciones</option>
                            </select>
                            @error('gerencia')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="unidad_adscripcion" class="form-label">Unidad de Adscripción *</label>
                            <input type="text" class="form-control @error('unidad_adscripcion') is-invalid @enderror" 
                                   id="unidad_adscripcion" name="unidad_adscripcion" value="{{ old('unidad_adscripcion') }}" required>
                            @error('unidad_adscripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="fecha_ingreso" class="form-label">Fecha de Ingreso *</label>
                            <input type="date" class="form-control @error('fecha_ingreso') is-invalid @enderror" 
                                   id="fecha_ingreso" name="fecha_ingreso" value="{{ old('fecha_ingreso') }}" required>
                            @error('fecha_ingreso')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="sueldo_actual" class="form-label">Sueldo Actual *</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" class="form-control @error('sueldo_actual') is-invalid @enderror" 
                                       id="sueldo_actual" name="sueldo_actual" value="{{ old('sueldo_actual') }}" required>
                            </div>
                            @error('sueldo_actual')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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
                </div>
            </div>
            
            <hr>
            
            <div class="d-flex justify-content-end">
                <a href="{{ route('personal.index') }}" class="btn btn-secondary me-2">
                    <i class="fas fa-times me-2"></i>
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>
                    Guardar Personal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-calcular antigüedad
    document.getElementById('fecha_ingreso').addEventListener('change', function() {
        const fechaIngreso = new Date(this.value);
        const hoy = new Date();
        const antiguedad = Math.floor((hoy - fechaIngreso) / (1000 * 60 * 60 * 24 * 365));
        
        if (antiguedad >= 0) {
            console.log('Antigüedad: ' + antiguedad + ' años');
        }
    });
</script>
@endpush