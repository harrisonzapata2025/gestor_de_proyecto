<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoParametro;
use App\Models\ValorParametro;

class ValorParametroController extends Controller
{
    public function store(Request $request, TipoParametro $tipoParametro)
    {
        $request->validate([
            'valor' => 'required|string|max:255',
        ]);

        $tipoParametro->valores()->create([
            'valor' => $request->valor,
        ]);

        return redirect()->route('tipos_parametros.show', $tipoParametro->id)
                         ->with('success', 'Valor agregado correctamente.');
    }
    public function destroy($tipoParametroId, $valorParametroId)
{
    $valor = ValorParametro::where('tipo_parametro_id', $tipoParametroId)
                           ->where('id', $valorParametroId)
                           ->firstOrFail();

    $valor->delete();

    return redirect()->route('tipos_parametros.index')->with('success', 'Valor eliminado correctamente.');
}
}