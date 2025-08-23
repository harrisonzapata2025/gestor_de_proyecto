<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Votante extends Model
{
    use HasFactory;

    protected $fillable = [
        'personal_id',
        'votacion_id',
        'gerencia',
        'coordinacion',
        'ha_votado',
        'opcion_votada',
        'fecha_voto',
    ];

    protected $casts = [
        'ha_votado' => 'boolean',
        'fecha_voto' => 'datetime',
    ];

    // Relaciones
    public function personal()
    {
        return $this->belongsTo(Personal::class);
    }

    public function votacion()
    {
        return $this->belongsTo(Votacion::class);
    }

    // Scopes
    public function scopeQueHanVotado($query)
    {
        return $query->where('ha_votado', true);
    }

    public function scopeQueNoHanVotado($query)
    {
        return $query->where('ha_votado', false);
    }

    public function scopePorGerencia($query, $gerencia)
    {
        return $query->where('gerencia', $gerencia);
    }

    public function scopePorCoordinacion($query, $coordinacion)
    {
        return $query->where('coordinacion', $coordinacion);
    }

    // Métodos
    public function votar($opcion)
    {
        $this->ha_votado = true;
        $this->opcion_votada = $opcion;
        $this->fecha_voto = now();
        $this->save();

        // Actualizar contador de votos en la votación
        $this->votacion->increment('votos_emitidos');
    }

    public function puedeVotar()
    {
        return !$this->ha_votado && $this->votacion->estaActiva();
    }
}
