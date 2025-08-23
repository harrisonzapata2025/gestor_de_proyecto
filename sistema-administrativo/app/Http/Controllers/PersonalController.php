<?php

namespace App\Http\Controllers;

use App\Models\Personal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PersonalController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:manage-personal');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personal = Personal::orderBy('apellidos')->paginate(15);
        return view('personal.index', compact('personal'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('personal.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'apellidos' => 'required|string|max:255',
            'nombres' => 'required|string|max:255',
            'cedula' => 'required|string|unique:personals,cedula|max:20',
            'cargo' => 'required|string|max:255',
            'extension' => 'nullable|string|max:20',
            'gerencia' => 'required|string|max:255',
            'unidad_adscripcion' => 'required|string|max:255',
            'fecha_ingreso' => 'required|date',
            'sueldo_actual' => 'required|numeric|min:0',
            'estado_civil' => 'nullable|string|max:50',
            'fecha_nacimiento' => 'nullable|date',
            'direccion' => 'nullable|string|max:500',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'emergencia_contacto' => 'nullable|string|max:255',
            'emergencia_telefono' => 'nullable|string|max:20',
            'tipo_sangre' => 'nullable|string|max:10',
            'observaciones' => 'nullable|string',
        ]);

        Personal::create($request->all());

        return redirect()->route('personal.index')
            ->with('success', 'Personal registrado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Personal $personal)
    {
        return view('personal.show', compact('personal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Personal $personal)
    {
        return view('personal.edit', compact('personal'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Personal $personal)
    {
        $request->validate([
            'apellidos' => 'required|string|max:255',
            'nombres' => 'required|string|max:255',
            'cedula' => 'required|string|max:20|unique:personals,cedula,' . $personal->id,
            'cargo' => 'required|string|max:255',
            'extension' => 'nullable|string|max:20',
            'gerencia' => 'required|string|max:255',
            'unidad_adscripcion' => 'required|string|max:255',
            'fecha_ingreso' => 'required|date',
            'sueldo_actual' => 'required|numeric|min:0',
            'estado_civil' => 'nullable|string|max:50',
            'fecha_nacimiento' => 'nullable|date',
            'direccion' => 'nullable|string|max:500',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'emergencia_contacto' => 'nullable|string|max:255',
            'emergencia_telefono' => 'nullable|string|max:20',
            'tipo_sangre' => 'nullable|string|max:10',
            'observaciones' => 'nullable|string',
        ]);

        $personal->update($request->all());

        return redirect()->route('personal.index')
            ->with('success', 'Datos del personal actualizados exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Personal $personal)
    {
        $personal->delete();

        return redirect()->route('personal.index')
            ->with('success', 'Personal eliminado exitosamente.');
    }

    /**
     * Generar reporte del personal
     */
    public function reporte(Personal $personal)
    {
        return view('personal.reporte', compact('personal'));
    }

    /**
     * Buscar personal
     */
    public function buscar(Request $request)
    {
        $query = $request->get('q');
        
        $personal = Personal::where('apellidos', 'LIKE', "%{$query}%")
            ->orWhere('nombres', 'LIKE', "%{$query}%")
            ->orWhere('cedula', 'LIKE', "%{$query}%")
            ->orWhere('cargo', 'LIKE', "%{$query}%")
            ->orWhere('gerencia', 'LIKE', "%{$query}%")
            ->orderBy('apellidos')
            ->paginate(15);

        return view('personal.index', compact('personal', 'query'));
    }
}
