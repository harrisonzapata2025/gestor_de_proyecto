<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vacacion extends Model
{
    use HasFactory;

    protected $table = 'vacaciones';

    protected $fillable = [
        'empleado_id',
        'periodo_vacacional',
        'fecha_desde',
        'fecha_hasta',
        'total_dias',
        'fecha_reintegro',
        'sueldo_actual',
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
        'estado'
    ];

    protected $casts = [
        'fecha_desde' => 'date',
        'fecha_hasta' => 'date',
        'fecha_reintegro' => 'date',
        'sueldo_actual' => 'decimal:2',
        'adelanto_quincena_1' => 'decimal:2',
        'adelanto_quincena_2' => 'decimal:2',
        'prima_profesionalizacion' => 'decimal:2',
        'otras_primas' => 'decimal:2',
        'descuentos' => 'decimal:2',
        'total' => 'decimal:2'
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }
}
