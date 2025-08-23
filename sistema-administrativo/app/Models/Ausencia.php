<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ausencia extends Model
{
    use HasFactory;

    protected $fillable = [
        'personal_id',
        'fecha_ausencia',
        'tipo_ausencia',
        'motivo',
        'documento_soporte',
        'justificada',
        'observaciones',
        'aprobado_por',
        'estado',
    ];

    protected $casts = [
        'fecha_ausencia' => 'date',
        'justificada' => 'boolean',
    ];

    // Relaciones
    public function personal()
    {
        return $this->belongsTo(Personal::class);
    }

    // Scopes
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopeAprobadas($query)
    {
        return $query->where('estado', 'aprobada');
    }

    public function scopeRechazadas($query)
    {
        return $query->where('estado', 'rechazada');
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo_ausencia', $tipo);
    }

    public function scopeJustificadas($query)
    {
        return $query->where('justificada', true);
    }

    public function scopeNoJustificadas($query)
    {
        return $query->where('justificada', false);
    }

    // Métodos
    public function puedeSerAprobada()
    {
        return $this->estado === 'pendiente';
    }

    public function puedeSerRechazada()
    {
        return $this->estado === 'pendiente';
    }

    public function marcarComoJustificada()
    {
        $this->justificada = true;
        $this->save();
    }

    public function marcarComoNoJustificada()
    {
        $this->justificada = false;
        $this->save();
    }
}
