<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;

class Empleado extends Model
{
    use HasFactory, HasRoles;

    protected $fillable = [
        'cedula',
        'nombres',
        'apellidos',
        'cargo',
        'extension',
        'gerencia',
        'unidad_adscripcion',
        'fecha_ingreso',
        'sueldo_actual',
        'email',
        'telefono',
        'direccion',
        'fecha_nacimiento',
        'estado'
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
        'fecha_nacimiento' => 'date',
        'sueldo_actual' => 'decimal:2'
    ];

    public function vacaciones()
    {
        return $this->hasMany(Vacacion::class);
    }

    public function viaticos()
    {
        return $this->hasMany(Viatico::class);
    }

    public function ausencias()
    {
        return $this->hasMany(Ausencia::class);
    }

    public function votosEmitidos()
    {
        return $this->hasMany(VotoEmitido::class);
    }

    public function getNombreCompletoAttribute()
    {
        return $this->apellidos . ' ' . $this->nombres;
    }
}
