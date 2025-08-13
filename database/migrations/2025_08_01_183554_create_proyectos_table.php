<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;

class ProyectoController extends Controller
{
    public function create()
    {
        return view('proyectos.create');
    }

    public function store(Request $request)
    {
        // Validación
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        // Guardar proyecto
        $proyecto = new Proyecto();
        $proyecto->nombre = $validated['nombre'];
        $proyecto->save();

        // Redirigir con mensaje
        return redirect()->route('proyectos.index')->with('success', 'Proyecto creado exitosamente.');
    }
    public function up()
{
    Schema::create('proyectos', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');
        $table->timestamps();
    });
}
}