@extends('layouts.app')

@section('title', 'Editar Empleado')

@section('actions')
<a href="{{ route('empleados.index') }}" class="btn btn-secondary">
    <i class="fas fa-arrow-left me-2"></i>Volver
</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Editar Empleado</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('empleados.update', $empleado) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="cedula" class="form-label">Cédula *</label>
                        <input type="text" class="form-control @error('cedula') is-invalid @enderror" 
                               id="cedula" name="cedula" value="{{ old('cedula', $empleado->cedula) }}" required>
                        @error('cedula')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', $empleado->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nombres" class="form-label">Nombres *</label>
                        <input type="text" class="form-control @error('nombres') is-invalid @enderror" 
                               id="nombres" name="nombres" value="{{ old('nombres', $empleado->nombres) }}" required>
                        @error('nombres')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="apellidos" class="form-label">Apellidos *</label>
                        <input type="text" class="form-control @error('apellidos') is-invalid @enderror" 
                               id="apellidos" name="apellidos" value="{{ old('apellidos', $empleado->apellidos) }}" required>
                        @error('apellidos')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="cargo" class="form-label">Cargo *</label>
                        <input type="text" class="form-control @error('cargo') is-invalid @enderror" 
                               id="cargo" name="cargo" value="{{ old('cargo', $empleado->cargo) }}" required>
                        @error('cargo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="extension" class="form-label">Extensión</label>
                        <input type="text" class="form-control @error('extension') is-invalid @enderror" 
                               id="extension" name="extension" value="{{ old('extension', $empleado->extension) }}">
                        @error('extension')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="gerencia" class="form-label">Gerencia *</label>
                        <select class="form-select @error('gerencia') is-invalid @enderror" id="gerencia" name="gerencia" required>
                            <option value="">Seleccione una gerencia</option>
                            <option value="Tecnología" {{ old('gerencia', $empleado->gerencia) == 'Tecnología' ? 'selected' : '' }}>Tecnología</option>
                            <option value="Recursos Humanos" {{ old('gerencia', $empleado->gerencia) == 'Recursos Humanos' ? 'selected' : '' }}>Recursos Humanos</option>
                            <option value="Finanzas" {{ old('gerencia', $empleado->gerencia) == 'Finanzas' ? 'selected' : '' }}>Finanzas</option>
                            <option value="Operaciones" {{ old('gerencia', $empleado->gerencia) == 'Operaciones' ? 'selected' : '' }}>Operaciones</option>
                            <option value="Administración" {{ old('gerencia', $empleado->gerencia) == 'Administración' ? 'selected' : '' }}>Administración</option>
                        </select>
                        @error('gerencia')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="unidad_adscripcion" class="form-label">Unidad de Adscripción *</label>
                        <input type="text" class="form-control @error('unidad_adscripcion') is-invalid @enderror" 
                               id="unidad_adscripcion" name="unidad_adscripcion" value="{{ old('unidad_adscripcion', $empleado->unidad_adscripcion) }}" required>
                        @error('unidad_adscripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="fecha_ingreso" class="form-label">Fecha de Ingreso *</label>
                        <input type="date" class="form-control @error('fecha_ingreso') is-invalid @enderror" 
                               id="fecha_ingreso" name="fecha_ingreso" value="{{ old('fecha_ingreso', $empleado->fecha_ingreso->format('Y-m-d')) }}" required>
                        @error('fecha_ingreso')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="sueldo_actual" class="form-label">Sueldo Actual *</label>
                        <input type="number" step="0.01" class="form-control @error('sueldo_actual') is-invalid @enderror" 
                               id="sueldo_actual" name="sueldo_actual" value="{{ old('sueldo_actual', $empleado->sueldo_actual) }}" required>
                        @error('sueldo_actual')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control @error('telefono') is-invalid @enderror" 
                               id="telefono" name="telefono" value="{{ old('telefono', $empleado->telefono) }}">
                        @error('telefono')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                        <input type="date" class="form-control @error('fecha_nacimiento') is-invalid @enderror" 
                               id="fecha_nacimiento" name="fecha_nacimiento" value="{{ old('fecha_nacimiento', $empleado->fecha_nacimiento ? $empleado->fecha_nacimiento->format('Y-m-d') : '') }}">
                        @error('fecha_nacimiento')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="direccion" class="form-label">Dirección</label>
                <textarea class="form-control @error('direccion') is-invalid @enderror" 
                          id="direccion" name="direccion" rows="3">{{ old('direccion', $empleado->direccion) }}</textarea>
                @error('direccion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Actualizar Empleado
                </button>
            </div>
        </form>
    </div>
</div>
@endsection