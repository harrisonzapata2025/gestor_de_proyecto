<?php

namespace App\Http\Controllers;

use App\Models\Vacacion;
use App\Models\Empleado;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class VacacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Vacacion::with('empleado');
        
        // Filtro por estado
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        
        $vacaciones = $query->orderBy('created_at', 'desc')->paginate(15);
        return view('vacaciones.index', compact('vacaciones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $empleados = cache()->remember('empleados_activos', 300, function () {
            return Empleado::where('estado', 'activo')->orderBy('apellidos')->get();
        });
        return view('vacaciones.create', compact('empleados'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'empleado_id' => 'required|exists:empleados,id',
            'periodo_vacacional' => 'required|string|max:255',
            'fecha_desde' => 'required|date',
            'fecha_hasta' => 'required|date|after:fecha_desde',
            'total_dias' => 'required|integer|min:1',
            'fecha_reintegro' => 'required|date|after:fecha_hasta',
            'sueldo_actual' => 'required|numeric|min:0',
            'adelanto_quincena_1' => 'nullable|numeric|min:0',
            'adelanto_quincena_2' => 'nullable|numeric|min:0',
            'dias_habiles' => 'required|integer|min:1',
            'cantidad_lunes' => 'required|integer|min:0',
            'feriados_sabados_domingos' => 'required|integer|min:0',
            'prima_profesionalizacion' => 'nullable|numeric|min:0',
            'otras_primas' => 'nullable|numeric|min:0',
            'descuentos' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string',
        ]);

        // Calcular total
        $total = $request->sueldo_actual + $request->prima_profesionalizacion + $request->otras_primas - $request->descuentos;

        $vacacion = Vacacion::create([
            'empleado_id' => $request->empleado_id,
            'periodo_vacacional' => $request->periodo_vacacional,
            'fecha_desde' => $request->fecha_desde,
            'fecha_hasta' => $request->fecha_hasta,
            'total_dias' => $request->total_dias,
            'fecha_reintegro' => $request->fecha_reintegro,
            'sueldo_actual' => $request->sueldo_actual,
            'adelanto_quincena_1' => $request->adelanto_quincena_1 ?? 0,
            'adelanto_quincena_2' => $request->adelanto_quincena_2 ?? 0,
            'dias_habiles' => $request->dias_habiles,
            'cantidad_lunes' => $request->cantidad_lunes,
            'feriados_sabados_domingos' => $request->feriados_sabados_domingos,
            'prima_profesionalizacion' => $request->prima_profesionalizacion ?? 0,
            'otras_primas' => $request->otras_primas ?? 0,
            'descuentos' => $request->descuentos ?? 0,
            'total' => $total,
            'observaciones' => $request->observaciones,
            'estado' => 'pendiente'
        ]);

        // Limpiar cache
        cache()->forget('vacaciones_pendientes');

        return redirect()->route('vacaciones.index')
            ->with('success', 'Solicitud de vacaciones creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Vacacion $vacacion)
    {
        $vacacion->load('empleado');
        return view('vacaciones.show', compact('vacacion'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vacacion $vacacion)
    {
        $empleados = cache()->remember('empleados_activos', 300, function () {
            return Empleado::where('estado', 'activo')->orderBy('apellidos')->get();
        });
        return view('vacaciones.edit', compact('vacacion', 'empleados'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vacacion $vacacion)
    {
        $request->validate([
            'empleado_id' => 'required|exists:empleados,id',
            'periodo_vacacional' => 'required|string|max:255',
            'fecha_desde' => 'required|date',
            'fecha_hasta' => 'required|date|after:fecha_desde',
            'total_dias' => 'required|integer|min:1',
            'fecha_reintegro' => 'required|date|after:fecha_hasta',
            'sueldo_actual' => 'required|numeric|min:0',
            'adelanto_quincena_1' => 'nullable|numeric|min:0',
            'adelanto_quincena_2' => 'nullable|numeric|min:0',
            'dias_habiles' => 'required|integer|min:1',
            'cantidad_lunes' => 'required|integer|min:0',
            'feriados_sabados_domingos' => 'required|integer|min:0',
            'prima_profesionalizacion' => 'nullable|numeric|min:0',
            'otras_primas' => 'nullable|numeric|min:0',
            'descuentos' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string',
        ]);

        // Calcular total
        $total = $request->sueldo_actual + $request->prima_profesionalizacion + $request->otras_primas - $request->descuentos;

        $vacacion->update([
            'empleado_id' => $request->empleado_id,
            'periodo_vacacional' => $request->periodo_vacacional,
            'fecha_desde' => $request->fecha_desde,
            'fecha_hasta' => $request->fecha_hasta,
            'total_dias' => $request->total_dias,
            'fecha_reintegro' => $request->fecha_reintegro,
            'sueldo_actual' => $request->sueldo_actual,
            'adelanto_quincena_1' => $request->adelanto_quincena_1 ?? 0,
            'adelanto_quincena_2' => $request->adelanto_quincena_2 ?? 0,
            'dias_habiles' => $request->dias_habiles,
            'cantidad_lunes' => $request->cantidad_lunes,
            'feriados_sabados_domingos' => $request->feriados_sabados_domingos,
            'prima_profesionalizacion' => $request->prima_profesionalizacion ?? 0,
            'otras_primas' => $request->otras_primas ?? 0,
            'descuentos' => $request->descuentos ?? 0,
            'total' => $total,
            'observaciones' => $request->observaciones,
        ]);

        return redirect()->route('vacaciones.index')
            ->with('success', 'Solicitud de vacaciones actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vacacion $vacacion)
    {
        $vacacion->delete();

        // Limpiar cache
        cache()->forget('vacaciones_pendientes');

        return redirect()->route('vacaciones.index')
            ->with('success', 'Solicitud de vacaciones eliminada exitosamente.');
    }

    /**
     * Generate PDF for the specified resource.
     */
    public function generatePdf(Vacacion $vacacion)
    {
        $vacacion->load('empleado');
        $pdf = PDF::loadView('vacaciones.pdf', compact('vacacion'));
        return $pdf->download('solicitud_vacaciones_' . $vacacion->empleado->cedula . '.pdf');
    }

    /**
     * Approve the specified resource.
     */
    public function approve(Vacacion $vacacion)
    {
        $vacacion->update([
            'estado' => 'aprobada',
            'aprobado_gerente_rrhh' => auth()->user()->name ?? 'Sistema'
        ]);

        // Limpiar cache
        cache()->forget('vacaciones_pendientes');

        return redirect()->route('vacaciones.index')
            ->with('success', 'Solicitud de vacaciones aprobada exitosamente.');
    }

    /**
     * Reject the specified resource.
     */
    public function reject(Vacacion $vacacion)
    {
        $vacacion->update([
            'estado' => 'rechazada',
            'aprobado_gerente_rrhh' => auth()->user()->name ?? 'Sistema'
        ]);

        // Limpiar cache
        cache()->forget('vacaciones_pendientes');

        return redirect()->route('vacaciones.index')
            ->with('success', 'Solicitud de vacaciones rechazada exitosamente.');
    }
}
