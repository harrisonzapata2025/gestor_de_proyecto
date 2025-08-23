<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpcionVotacion extends Model
{
    use HasFactory;

    protected $fillable = [
        'votacion_id',
        'opcion',
        'votos'
    ];

    public function votacion()
    {
        return $this->belongsTo(Votacion::class);
    }

    public function votosEmitidos()
    {
        return $this->hasMany(VotoEmitido::class, 'opcion_id');
    }
}
