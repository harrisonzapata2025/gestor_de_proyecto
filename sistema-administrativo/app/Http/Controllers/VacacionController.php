<?php

namespace App\Http\Controllers;

use App\Models\Vacacion;
use App\Models\Personal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VacacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user->canManagePersonal()) {
            $vacaciones = Vacacion::with('personal')->orderBy('created_at', 'desc')->paginate(15);
        } else {
            $vacaciones = Vacacion::where('personal_id', $user->personal_id)
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        }

        return view('vacaciones.index', compact('vacaciones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $personal = Personal::orderBy('apellidos')->get();
        return view('vacaciones.create', compact('personal'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'personal_id' => 'required|exists:personals,id',
            'fecha_solicitud' => 'required|date',
            'periodo_vacacional' => 'required|string|max:255',
            'fecha_desde' => 'required|date|after_or_equal:today',
            'fecha_hasta' => 'required|date|after:fecha_desde',
            'total_dias' => 'required|integer|min:1',
            'fecha_reintegro' => 'required|date|after:fecha_hasta',
            'dias_habiles' => 'required|integer|min:1',
            'cantidad_lunes' => 'required|integer|min:0',
            'feriados_sabados_domingos' => 'required|integer|min:0',
            'prima_profesionalizacion' => 'nullable|numeric|min:0',
            'otras_primas' => 'nullable|numeric|min:0',
            'descuentos' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['elaborado_por'] = Auth::user()->name;
        
        $vacacion = Vacacion::create($data);
        $vacacion->calcularTotal();

        return redirect()->route('vacaciones.index')
            ->with('success', 'Solicitud de vacaciones creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Vacacion $vacacion)
    {
        return view('vacaciones.show', compact('vacacion'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vacacion $vacacion)
    {
        $personal = Personal::orderBy('apellidos')->get();
        return view('vacaciones.edit', compact('vacacion', 'personal'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vacacion $vacacion)
    {
        $request->validate([
            'personal_id' => 'required|exists:personals,id',
            'fecha_solicitud' => 'required|date',
            'periodo_vacacional' => 'required|string|max:255',
            'fecha_desde' => 'required|date',
            'fecha_hasta' => 'required|date|after:fecha_desde',
            'total_dias' => 'required|integer|min:1',
            'fecha_reintegro' => 'required|date|after:fecha_hasta',
            'dias_habiles' => 'required|integer|min:1',
            'cantidad_lunes' => 'required|integer|min:0',
            'feriados_sabados_domingos' => 'required|integer|min:0',
            'prima_profesionalizacion' => 'nullable|numeric|min:0',
            'otras_primas' => 'nullable|numeric|min:0',
            'descuentos' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string',
        ]);

        $vacacion->update($request->all());
        $vacacion->calcularTotal();

        return redirect()->route('vacaciones.index')
            ->with('success', 'Solicitud de vacaciones actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vacacion $vacacion)
    {
        if ($vacacion->estado !== 'pendiente') {
            return redirect()->route('vacaciones.index')
                ->with('error', 'No se puede eliminar una solicitud que ya ha sido procesada.');
        }

        $vacacion->delete();

        return redirect()->route('vacaciones.index')
            ->with('success', 'Solicitud de vacaciones eliminada exitosamente.');
    }

    /**
     * Aprobar solicitud de vacaciones
     */
    public function aprobar(Request $request, Vacacion $vacacion)
    {
        if (!$vacacion->puedeSerAprobada()) {
            return redirect()->route('vacaciones.show', $vacacion)
                ->with('error', 'Esta solicitud no puede ser aprobada.');
        }

        $vacacion->estado = 'aprobada';
        $vacacion->aprobado_gerente_rrhh = Auth::user()->name;
        $vacacion->save();

        return redirect()->route('vacaciones.show', $vacacion)
            ->with('success', 'Solicitud de vacaciones aprobada exitosamente.');
    }

    /**
     * Rechazar solicitud de vacaciones
     */
    public function rechazar(Request $request, Vacacion $vacacion)
    {
        if (!$vacacion->puedeSerRechazada()) {
            return redirect()->route('vacaciones.show', $vacacion)
                ->with('error', 'Esta solicitud no puede ser rechazada.');
        }

        $request->validate([
            'observaciones' => 'required|string',
        ]);

        $vacacion->estado = 'rechazada';
        $vacacion->observaciones = $request->observaciones;
        $vacacion->save();

        return redirect()->route('vacaciones.show', $vacacion)
            ->with('success', 'Solicitud de vacaciones rechazada exitosamente.');
    }

    /**
     * Imprimir solicitud de vacaciones
     */
    public function imprimir(Vacacion $vacacion)
    {
        return view('vacaciones.imprimir', compact('vacacion'));
    }
}
