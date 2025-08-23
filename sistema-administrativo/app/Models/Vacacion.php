<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vacacion extends Model
{
    use HasFactory;

    protected $fillable = [
        'personal_id',
        'fecha_solicitud',
        'periodo_vacacional',
        'fecha_desde',
        'fecha_hasta',
        'total_dias',
        'fecha_reintegro',
        'adelanto_quincena_1',
        'adelanto_quincena_2',
        'dias_habiles',
        'cantidad_lunes',
        'feriados_sabados_domingos',
        'prima_profesionalizacion',
        'otras_primas',
        'descuentos',
        'total',
        'observaciones',
        'elaborado_por',
        'revisado_por',
        'aprobado_gerente_rrhh',
        'firma_empleado',
        'firma_gerente_linea',
        'firma_gerente_general',
        'estado',
    ];

    protected $casts = [
        'fecha_solicitud' => 'date',
        'fecha_desde' => 'date',
        'fecha_hasta' => 'date',
        'fecha_reintegro' => 'date',
        'adelanto_quincena_1' => 'decimal:2',
        'adelanto_quincena_2' => 'decimal:2',
        'prima_profesionalizacion' => 'decimal:2',
        'otras_primas' => 'decimal:2',
        'descuentos' => 'decimal:2',
        'total' => 'decimal:2',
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

    // Métodos
    public function calcularTotal()
    {
        $this->total = $this->prima_profesionalizacion + $this->otras_primas - $this->descuentos;
        $this->save();
    }

    public function puedeSerAprobada()
    {
        return $this->estado === 'pendiente';
    }

    public function puedeSerRechazada()
    {
        return in_array($this->estado, ['pendiente', 'en_proceso']);
    }
}
