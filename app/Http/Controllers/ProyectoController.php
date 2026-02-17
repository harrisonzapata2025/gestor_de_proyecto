<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sistema;
use App\Models\Lider;
use App\Models\Seguimiento;
use App\Models\Tecnologico;
use App\Models\TipoProyecto;
use App\Models\Prioridad;
use App\Models\Clasificacion;
use App\Models\Ambiente;
use App\Models\Proyecto;

class ProyectoController extends Controller
{
    public function create()
    {
        return view('proyectos.create', [
            'sistemas' => \App\Models\Sistema::all(),
        'lideres' => \App\Models\Lider::all(),
        'seguimientos' => \App\Models\Seguimiento::all(),
        'tecnologicos' => \App\Models\Tecnologico::all(),
        'tipos' => \App\Models\TipoProyecto::all(),
        'prioridades' => \App\Models\Prioridad::all(),
        'clasificaciones' => \App\Models\Clasificacion::all(),
        'ambientes' => \App\Models\Ambiente::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|max:100',
            'sistema_id' => 'required|exists:sistemas,id',
            'lider_id' => 'required|exists:lideres,id',
            'seguimiento_id' => 'required|exists:seguimientos,id',
            'tecnologico_id' => 'required|exists:tecnologicos,id',
            'usuario_funcional' => 'nullable|string|max:255',
            'recursos' => 'nullable|string|max:255',
            'tipo_id' => 'required|exists:tipo_proyectos,id',
            'prioridad_id' => 'required|exists:prioridades,id',
            'clasificacion_id' => 'required|exists:clasificaciones,id',
            'ambiente_id' => 'required|exists:ambientes,id',
            'avance' => 'nullable|numeric|min:0|max:100',
            'documento' => 'nullable|string|max:255',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'observaciones' => 'nullable|string',
            'ejecutar' => 'required|in:1,2',
        ]);

        Proyecto::create($validated);

        return redirect()->route('dashboard')->with('success', 'Proyecto creado exitosamente.');
    }
}