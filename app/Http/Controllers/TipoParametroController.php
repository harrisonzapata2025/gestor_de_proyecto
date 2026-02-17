<?php

namespace App\Http\Controllers;

use App\Models\TipoParametro;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class TipoParametroController extends Controller
{
    public function index()
    {
       $tiposParametros = TipoParametro::with('valores')->get();
        return view('tipos_parametros.index', compact('tiposParametros'));
    }

    public function create()
    {
        return view('tipos_parametros.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        TipoParametro::create([
            'nombre' => $request->nombre,
        ]);

        return redirect()->route('tipos_parametros.index')
                         ->with('success', 'Tipo de parámetro creado correctamente.');
    }

    public function show($id)
    {
        $tipoParametro = TipoParametro::with('valores')->findOrFail($id);
        return view('tipos_parametros.show', compact('tipoParametro'));
    }

    public function edit($id)
    {
        $tipo = TipoParametro::findOrFail($id);
        return view('tipos_parametros.edit', compact('tipo'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        $tipo = TipoParametro::findOrFail($id);
        $tipo->nombre = $request->nombre;
        $tipo->save();

        return redirect()->route('tipos_parametros.index')
                         ->with('success', 'Tipo de parámetro actualizado correctamente.');
    }

    public function destroy($id): RedirectResponse
    {
        $tipo = TipoParametro::findOrFail($id);
        $tipo->delete();

        return redirect()->route('tipos_parametros.index')
                         ->with('success', 'Tipo de parámetro eliminado correctamente.');
    }
}