@extends('layouts.app')

@section('title', 'Nueva Votación')

@section('actions')
<a href="{{ route('votaciones.index') }}" class="btn btn-secondary">
    <i class="fas fa-arrow-left me-2"></i>Volver
</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Nueva Votación</h5>
    </div>
    <div class="card-body">
        <p class="text-center">Formulario de votación en desarrollo...</p>
    </div>
</div>
@endsection