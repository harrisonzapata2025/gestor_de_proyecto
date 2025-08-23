<?php

namespace App\Http\Controllers;

use App\Models\Ausencia;
use App\Models\Personal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AusenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user->canManagePersonal()) {
            $ausencias = Ausencia::with('personal')->orderBy('created_at', 'desc')->paginate(15);
        } else {
            $ausencias = Ausencia::where('personal_id', $user->personal_id)
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        }

        return view('ausencias.index', compact('ausencias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $personal = Personal::orderBy('apellidos')->get();
        return view('ausencias.create', compact('personal'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'personal_id' => 'required|exists:personals,id',
            'fecha_ausencia' => 'required|date',
            'tipo_ausencia' => 'required|in:permiso,licencia,incapacidad,otro',
            'motivo' => 'required|string|max:500',
            'documento_soporte' => 'nullable|string|max:255',
            'justificada' => 'boolean',
            'observaciones' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['justificada'] = $request->has('justificada');

        Ausencia::create($data);

        return redirect()->route('ausencias.index')
            ->with('success', 'Ausencia registrada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ausencia $ausencia)
    {
        return view('ausencias.show', compact('ausencia'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ausencia $ausencia)
    {
        $personal = Personal::orderBy('apellidos')->get();
        return view('ausencias.edit', compact('ausencia', 'personal'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ausencia $ausencia)
    {
        $request->validate([
            'personal_id' => 'required|exists:personals,id',
            'fecha_ausencia' => 'required|date',
            'tipo_ausencia' => 'required|in:permiso,licencia,incapacidad,otro',
            'motivo' => 'required|string|max:500',
            'documento_soporte' => 'nullable|string|max:255',
            'justificada' => 'boolean',
            'observaciones' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['justificada'] = $request->has('justificada');

        $ausencia->update($data);

        return redirect()->route('ausencias.index')
            ->with('success', 'Ausencia actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ausencia $ausencia)
    {
        if ($ausencia->estado !== 'pendiente') {
            return redirect()->route('ausencias.index')
                ->with('error', 'No se puede eliminar una ausencia que ya ha sido procesada.');
        }

        $ausencia->delete();

        return redirect()->route('ausencias.index')
            ->with('success', 'Ausencia eliminada exitosamente.');
    }

    /**
     * Aprobar ausencia
     */
    public function aprobar(Request $request, Ausencia $ausencia)
    {
        if (!$ausencia->puedeSerAprobada()) {
            return redirect()->route('ausencias.show', $ausencia)
                ->with('error', 'Esta ausencia no puede ser aprobada.');
        }

        $ausencia->estado = 'aprobada';
        $ausencia->aprobado_por = Auth::user()->name;
        $ausencia->save();

        return redirect()->route('ausencias.show', $ausencia)
            ->with('success', 'Ausencia aprobada exitosamente.');
    }

    /**
     * Rechazar ausencia
     */
    public function rechazar(Request $request, Ausencia $ausencia)
    {
        if (!$ausencia->puedeSerRechazada()) {
            return redirect()->route('ausencias.show', $ausencia)
                ->with('error', 'Esta ausencia no puede ser rechazada.');
        }

        $request->validate([
            'observaciones' => 'required|string',
        ]);

        $ausencia->estado = 'rechazada';
        $ausencia->observaciones = $request->observaciones;
        $ausencia->aprobado_por = Auth::user()->name;
        $ausencia->save();

        return redirect()->route('ausencias.show', $ausencia)
            ->with('success', 'Ausencia rechazada exitosamente.');
    }

    /**
     * Justificar ausencia
     */
    public function justificar(Request $request, Ausencia $ausencia)
    {
        $request->validate([
            'justificada' => 'required|boolean',
        ]);

        if ($request->justificada) {
            $ausencia->marcarComoJustificada();
            $mensaje = 'Ausencia marcada como justificada.';
        } else {
            $ausencia->marcarComoNoJustificada();
            $mensaje = 'Ausencia marcada como no justificada.';
        }

        return redirect()->route('ausencias.show', $ausencia)
            ->with('success', $mensaje);
    }
}
