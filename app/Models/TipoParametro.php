<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoParametro extends Model
{
    protected $fillable = ['nombre'];

    public function valores()
    {
        return $this->hasMany(ValorParametro::class, 'tipo_id');
    }
}