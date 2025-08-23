<?php

namespace App\Http\Controllers;

use App\Models\Votacion;
use App\Models\Votante;
use App\Models\Personal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VotacionController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:manage-votaciones')->except(['votar', 'procesarVoto']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $votaciones = Votacion::orderBy('created_at', 'desc')->paginate(15);
        return view('votaciones.index', compact('votaciones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('votaciones.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'tipo' => 'required|in:gerencia,coordinacion',
            'gerencia' => 'required_if:tipo,gerencia|nullable|string|max:255',
            'coordinacion' => 'required_if:tipo,coordinacion|nullable|string|max:255',
            'opciones_voto' => 'required|array|min:2',
            'opciones_voto.*' => 'required|string|max:255',
        ]);

        $data = $request->all();
        $data['opciones_voto'] = $request->opciones_voto;
        $data['total_votantes'] = 0;
        $data['votos_emitidos'] = 0;

        Votacion::create($data);

        return redirect()->route('votaciones.index')
            ->with('success', 'Votación creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Votacion $votacion)
    {
        $votantes = $votacion->votantes()->with('personal')->paginate(15);
        return view('votaciones.show', compact('votacion', 'votantes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Votacion $votacion)
    {
        return view('votaciones.edit', compact('votacion'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Votacion $votacion)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'tipo' => 'required|in:gerencia,coordinacion',
            'gerencia' => 'required_if:tipo,gerencia|nullable|string|max:255',
            'coordinacion' => 'required_if:tipo,coordinacion|nullable|string|max:255',
            'opciones_voto' => 'required|array|min:2',
            'opciones_voto.*' => 'required|string|max:255',
        ]);

        $data = $request->all();
        $data['opciones_voto'] = $request->opciones_voto;

        $votacion->update($data);

        return redirect()->route('votaciones.index')
            ->with('success', 'Votación actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Votacion $votacion)
    {
        if ($votacion->estado !== 'activa') {
            return redirect()->route('votaciones.index')
                ->with('error', 'No se puede eliminar una votación que ya ha sido cerrada.');
        }

        $votacion->delete();

        return redirect()->route('votaciones.index')
            ->with('success', 'Votación eliminada exitosamente.');
    }

    /**
     * Mostrar resultados de la votación
     */
    public function resultados(Votacion $votacion)
    {
        $resultados = $votacion->obtenerResultados();
        $porcentajeParticipacion = $votacion->calcularPorcentajeParticipacion();
        
        return view('votaciones.resultados', compact('votacion', 'resultados', 'porcentajeParticipacion'));
    }

    /**
     * Mostrar lista de votantes
     */
    public function listaVotantes(Votacion $votacion)
    {
        $votantes = $votacion->votantes()->with('personal')->paginate(20);
        return view('votaciones.lista-votantes', compact('votacion', 'votantes'));
    }

    /**
     * Agregar votantes a la votación
     */
    public function agregarVotantes(Request $request, Votacion $votacion)
    {
        $request->validate([
            'personal_ids' => 'required|array',
            'personal_ids.*' => 'exists:personals,id',
        ]);

        foreach ($request->personal_ids as $personalId) {
            $personal = Personal::find($personalId);
            
            // Verificar si ya es votante
            if (!$votacion->votantes()->where('personal_id', $personalId)->exists()) {
                Votante::create([
                    'personal_id' => $personalId,
                    'votacion_id' => $votacion->id,
                    'gerencia' => $personal->gerencia,
                    'coordinacion' => $personal->unidad_adscripcion,
                    'ha_votado' => false,
                ]);
            }
        }

        // Actualizar total de votantes
        $votacion->total_votantes = $votacion->votantes()->count();
        $votacion->save();

        return redirect()->route('votaciones.lista-votantes', $votacion)
            ->with('success', 'Votantes agregados exitosamente.');
    }

    /**
     * Mostrar formulario de votación para usuarios
     */
    public function votar(Votacion $votacion)
    {
        $user = Auth::user();
        
        if (!$user->personal_id) {
            return redirect()->route('dashboard')
                ->with('error', 'No tienes permisos para votar.');
        }

        $votante = $votacion->votantes()
            ->where('personal_id', $user->personal_id)
            ->first();

        if (!$votante) {
            return redirect()->route('dashboard')
                ->with('error', 'No estás registrado como votante en esta votación.');
        }

        if (!$votacion->estaActiva()) {
            return redirect()->route('dashboard')
                ->with('error', 'Esta votación no está activa.');
        }

        if ($votante->ha_votado) {
            return redirect()->route('dashboard')
                ->with('error', 'Ya has votado en esta votación.');
        }

        return view('votaciones.votar', compact('votacion', 'votante'));
    }

    /**
     * Procesar el voto del usuario
     */
    public function procesarVoto(Request $request, Votacion $votacion)
    {
        $request->validate([
            'opcion_votada' => 'required|string',
        ]);

        $user = Auth::user();
        
        if (!$user->personal_id) {
            return redirect()->route('dashboard')
                ->with('error', 'No tienes permisos para votar.');
        }

        $votante = $votacion->votantes()
            ->where('personal_id', $user->personal_id)
            ->first();

        if (!$votante || $votante->ha_votado || !$votacion->estaActiva()) {
            return redirect()->route('dashboard')
                ->with('error', 'No puedes votar en este momento.');
        }

        // Verificar que la opción sea válida
        if (!in_array($request->opcion_votada, $votacion->opciones_voto)) {
            return redirect()->back()
                ->with('error', 'Opción de voto inválida.');
        }

        $votante->votar($request->opcion_votada);

        return redirect()->route('dashboard')
            ->with('success', 'Tu voto ha sido registrado exitosamente.');
    }
}
