<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personal extends Model
{
    use HasFactory;

    protected $fillable = [
        'apellidos',
        'nombres',
        'cedula',
        'cargo',
        'extension',
        'gerencia',
        'unidad_adscripcion',
        'fecha_ingreso',
        'sueldo_actual',
        'estado_civil',
        'fecha_nacimiento',
        'direccion',
        'telefono',
        'email',
        'emergencia_contacto',
        'emergencia_telefono',
        'tipo_sangre',
        'observaciones',
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
        'fecha_nacimiento' => 'date',
        'sueldo_actual' => 'decimal:2',
    ];

    // Relaciones
    public function user()
    {
        return $this->hasOne(User::class);
    }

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

    public function votantes()
    {
        return $this->hasMany(Votante::class);
    }

    // Accessors
    public function getNombreCompletoAttribute()
    {
        return $this->apellidos . ' ' . $this->nombres;
    }

    public function getAntiguedadAttribute()
    {
        return $this->fecha_ingreso->diffInYears(now());
    }
}
