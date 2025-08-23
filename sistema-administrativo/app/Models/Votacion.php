<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Votacion extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'descripcion',
        'fecha_inicio',
        'fecha_fin',
        'tipo',
        'gerencia',
        'coordinacion',
        'total_votantes',
        'votos_emitidos',
        'estado',
        'opciones_voto',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'opciones_voto' => 'array',
    ];

    // Relaciones
    public function votantes()
    {
        return $this->hasMany(Votante::class);
    }

    // Scopes
    public function scopeActivas($query)
    {
        return $query->where('estado', 'activa');
    }

    public function scopeCerradas($query)
    {
        return $query->where('estado', 'cerrada');
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopePorGerencia($query, $gerencia)
    {
        return $query->where('gerencia', $gerencia);
    }

    // Métodos
    public function estaActiva()
    {
        return $this->estado === 'activa' && 
               now()->between($this->fecha_inicio, $this->fecha_fin);
    }

    public function puedeVotar($personalId)
    {
        return $this->votantes()
            ->where('personal_id', $personalId)
            ->where('ha_votado', false)
            ->exists();
    }

    public function calcularPorcentajeParticipacion()
    {
        if ($this->total_votantes > 0) {
            return round(($this->votos_emitidos / $this->total_votantes) * 100, 2);
        }
        return 0;
    }

    public function obtenerResultados()
    {
        return $this->votantes()
            ->whereNotNull('opcion_votada')
            ->selectRaw('opcion_votada, COUNT(*) as total')
            ->groupBy('opcion_votada')
            ->orderBy('total', 'desc')
            ->get();
    }
}
