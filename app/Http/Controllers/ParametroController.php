<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreParametroRequest;
use App\Http\Requests\UpdateParametroRequest;
use App\Models\Parametro;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParametroController extends Controller
{
    /**
     * Muestra el listado de parámetros.
     */
    public function index(): View
    {
        $parametros = Parametro::orderBy('id')->get();
        return view('parametros.index', compact('parametros'));
    }

    /**
     * Muestra el formulario para crear un nuevo parámetro.
     */
    public function create(): View
    {
        $parametros = Parametro::orderBy('id')->get();
        return view('parametros.create', compact('parametros'));
    }

    /**
     * Guarda un nuevo parámetro en la base de datos.
     */
    public function store(StoreParametroRequest $request): RedirectResponse
    {
        Parametro::create($request->validated());

        return redirect()
            ->route('parametros.index')
            ->with('success', 'Parámetro creado correctamente.');
    }

    /**
     * Muestra el formulario para editar un parámetro existente.
     */
    public function edit(Parametro $parametro): View
    {
        return view('parametros.edit', compact('parametro'));
    }

    /**
     * Actualiza un parámetro existente en la base de datos.
     */
    public function update(UpdateParametroRequest $request, Parametro $parametro): RedirectResponse
    {
        $parametro->update($request->validated());

        return redirect()
            ->route('parametros.index')
            ->with('success', 'Parámetro actualizado correctamente.');
    }

    /**
     * Elimina un parámetro de la base de datos.
     */
    public function destroy(Parametro $parametro): RedirectResponse
    {
        $parametro->delete();

        return redirect()
            ->route('parametros.index')
            ->with('success', 'Parámetro eliminado correctamente.');
    }
}