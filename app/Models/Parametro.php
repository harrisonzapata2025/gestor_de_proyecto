<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parametro extends Model
{
    use HasFactory;

    protected $table = 'parametros';

    // Asignación masiva
    protected $fillable = [
        'grupo',
        'valor',
        'descripcion',
        'activo',
    ];

    /**
     * Scope para filtrar por grupo.
     */
    public function scopeDeGrupo($query, string $grupo)
    {
        return $query->where('grupo', $grupo)->where('activo', true);
    }

    /**
     * Scope para obtener solo activos o todos.
     */
    public function scopeSoloActivos($query)
    {
        return $query->where('activo', true);
    }
}