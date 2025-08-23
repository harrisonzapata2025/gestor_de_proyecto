<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Viatico extends Model
{
    use HasFactory;

    protected $table = 'viaticos';

    protected $fillable = [
        'empleado_id',
        'motivo',
        'destino',
        'fecha_salida',
        'fecha_regreso',
        'dias',
        'monto_solicitado',
        'monto_aprobado',
        'justificacion',
        'estado',
        'aprobado_por'
    ];

    protected $casts = [
        'fecha_salida' => 'date',
        'fecha_regreso' => 'date',
        'monto_solicitado' => 'decimal:2',
        'monto_aprobado' => 'decimal:2'
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }
}
