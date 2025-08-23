<?php

namespace App\Http\Controllers;

use App\Models\Viatico;
use App\Models\Personal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ViaticoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user->canManagePersonal()) {
            $viaticos = Viatico::with('personal')->orderBy('created_at', 'desc')->paginate(15);
        } else {
            $viaticos = Viatico::where('personal_id', $user->personal_id)
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        }

        return view('viaticos.index', compact('viaticos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $personal = Personal::orderBy('apellidos')->get();
        return view('viaticos.create', compact('personal'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'personal_id' => 'required|exists:personals,id',
            'fecha_solicitud' => 'required|date',
            'destino' => 'required|string|max:255',
            'motivo_viaje' => 'required|string|max:500',
            'fecha_salida' => 'required|date|after_or_equal:today',
            'fecha_regreso' => 'required|date|after:fecha_salida',
            'dias_viaje' => 'required|integer|min:1',
            'monto_solicitado' => 'required|numeric|min:0',
            'monto_viatico_diario' => 'required|numeric|min:0',
            'monto_transporte' => 'nullable|numeric|min:0',
            'monto_hospedaje' => 'nullable|numeric|min:0',
            'monto_alimentacion' => 'nullable|numeric|min:0',
            'monto_otros' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['firma_solicitante'] = Auth::user()->name;
        
        $viatico = Viatico::create($data);
        $viatico->calcularTotalGastos();

        return redirect()->route('viaticos.index')
            ->with('success', 'Solicitud de viáticos creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Viatico $viatico)
    {
        return view('viaticos.show', compact('viatico'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Viatico $viatico)
    {
        $personal = Personal::orderBy('apellidos')->get();
        return view('viaticos.edit', compact('viatico', 'personal'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Viatico $viatico)
    {
        $request->validate([
            'personal_id' => 'required|exists:personals,id',
            'fecha_solicitud' => 'required|date',
            'destino' => 'required|string|max:255',
            'motivo_viaje' => 'required|string|max:500',
            'fecha_salida' => 'required|date',
            'fecha_regreso' => 'required|date|after:fecha_salida',
            'dias_viaje' => 'required|integer|min:1',
            'monto_solicitado' => 'required|numeric|min:0',
            'monto_viatico_diario' => 'required|numeric|min:0',
            'monto_transporte' => 'nullable|numeric|min:0',
            'monto_hospedaje' => 'nullable|numeric|min:0',
            'monto_alimentacion' => 'nullable|numeric|min:0',
            'monto_otros' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string',
        ]);

        $viatico->update($request->all());
        $viatico->calcularTotalGastos();

        return redirect()->route('viaticos.index')
            ->with('success', 'Solicitud de viáticos actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Viatico $viatico)
    {
        if ($viatico->estado !== 'pendiente') {
            return redirect()->route('viaticos.index')
                ->with('error', 'No se puede eliminar una solicitud que ya ha sido procesada.');
        }

        $viatico->delete();

        return redirect()->route('viaticos.index')
            ->with('success', 'Solicitud de viáticos eliminada exitosamente.');
    }

    /**
     * Aprobar solicitud de viáticos
     */
    public function aprobar(Request $request, Viatico $viatico)
    {
        if (!$viatico->puedeSerAprobado()) {
            return redirect()->route('viaticos.show', $viatico)
                ->with('error', 'Esta solicitud no puede ser aprobada.');
        }

        $request->validate([
            'monto_aprobado' => 'required|numeric|min:0',
        ]);

        $viatico->estado = 'aprobado';
        $viatico->monto_aprobado = $request->monto_aprobado;
        $viatico->aprobado_por = Auth::user()->name;
        $viatico->firma_aprobador = Auth::user()->name;
        $viatico->save();

        return redirect()->route('viaticos.show', $viatico)
            ->with('success', 'Solicitud de viáticos aprobada exitosamente.');
    }

    /**
     * Rechazar solicitud de viáticos
     */
    public function rechazar(Request $request, Viatico $viatico)
    {
        if (!$viatico->puedeSerAprobado()) {
            return redirect()->route('viaticos.show', $viatico)
                ->with('error', 'Esta solicitud no puede ser rechazada.');
        }

        $request->validate([
            'observaciones' => 'required|string',
        ]);

        $viatico->estado = 'rechazado';
        $viatico->observaciones = $request->observaciones;
        $viatico->save();

        return redirect()->route('viaticos.show', $viatico)
            ->with('success', 'Solicitud de viáticos rechazada exitosamente.');
    }

    /**
     * Imprimir solicitud de viáticos
     */
    public function imprimir(Viatico $viatico)
    {
        return view('viaticos.imprimir', compact('viatico'));
    }
}
