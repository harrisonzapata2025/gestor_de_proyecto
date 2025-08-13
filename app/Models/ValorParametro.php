<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ValorParametro extends Model
{
    protected $fillable = ['nombre', 'tipo_parametro_id'];

    public function tipoParametro()
    {
        return $this->belongsTo(TipoParametro::class,'tipo_id');
        
    }
}