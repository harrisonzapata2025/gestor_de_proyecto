<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VotoEmitido extends Model
{
    use HasFactory;

    protected $fillable = [
        'votacion_id',
        'empleado_id',
        'opcion_id',
        'fecha_voto'
    ];

    protected $casts = [
        'fecha_voto' => 'datetime'
    ];

    public function votacion()
    {
        return $this->belongsTo(Votacion::class);
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }

    public function opcion()
    {
        return $this->belongsTo(OpcionVotacion::class, 'opcion_id');
    }
}
