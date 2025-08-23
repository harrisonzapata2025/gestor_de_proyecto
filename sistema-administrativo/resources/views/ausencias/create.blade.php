@extends('layouts.app')

@section('title', 'Nueva Ausencia')

@section('actions')
<a href="{{ route('ausencias.index') }}" class="btn btn-secondary">
    <i class="fas fa-arrow-left me-2"></i>Volver
</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Nueva Ausencia</h5>
    </div>
    <div class="card-body">
        <p class="text-center">Formulario de ausencias en desarrollo...</p>
    </div>
</div>
@endsection