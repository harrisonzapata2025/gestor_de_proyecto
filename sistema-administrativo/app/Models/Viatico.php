<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Viatico extends Model
{
    use HasFactory;

    protected $fillable = [
        'personal_id',
        'fecha_solicitud',
        'destino',
        'motivo_viaje',
        'fecha_salida',
        'fecha_regreso',
        'dias_viaje',
        'monto_solicitado',
        'monto_aprobado',
        'monto_viatico_diario',
        'monto_transporte',
        'monto_hospedaje',
        'monto_alimentacion',
        'monto_otros',
        'total_gastos',
        'observaciones',
        'aprobado_por',
        'firma_solicitante',
        'firma_aprobador',
        'estado',
    ];

    protected $casts = [
        'fecha_solicitud' => 'date',
        'fecha_salida' => 'date',
        'fecha_regreso' => 'date',
        'monto_solicitado' => 'decimal:2',
        'monto_aprobado' => 'decimal:2',
        'monto_viatico_diario' => 'decimal:2',
        'monto_transporte' => 'decimal:2',
        'monto_hospedaje' => 'decimal:2',
        'monto_alimentacion' => 'decimal:2',
        'monto_otros' => 'decimal:2',
        'total_gastos' => 'decimal:2',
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

    public function scopeAprobados($query)
    {
        return $query->where('estado', 'aprobado');
    }

    public function scopeLiquidados($query)
    {
        return $query->where('estado', 'liquidado');
    }

    // Métodos
    public function calcularTotalGastos()
    {
        $this->total_gastos = $this->monto_transporte + $this->monto_hospedaje + 
                             $this->monto_alimentacion + $this->monto_otros;
        $this->save();
    }

    public function puedeSerAprobado()
    {
        return $this->estado === 'pendiente';
    }

    public function puedeSerLiquidado()
    {
        return $this->estado === 'aprobado';
    }
}
