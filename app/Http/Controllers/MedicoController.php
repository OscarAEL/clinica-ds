<?php

namespace App\Http\Controllers;

use App\Models\Medico;
use Illuminate\Http\Request;
use App\Models\Especialidad;

class MedicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $medicos = Medico::with('especialidad')->get();

        return view('medicos.index', compact('medicos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $especialidades = Especialidad::all();

        return view('medicos.create', compact('especialidades'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validaciones estrictas exigidas en desarrollo profesional
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'cmp' => 'required|string|max:20|unique:medicos,cmp',
            'especialidad_id' => 'required|exists:especialidades,id',
        ]);

        // 2. Registro directo mediante asignación masiva (Mass Assignment)
        Medico::create($request->all());

        // 3. Redirección con un mensaje flash de éxito para Blade
        return redirect()->route('medicos.index')->with('success', 'Médico registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Medico $medico)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Medico $medico)
    {
        $especialidades = Especialidad::all();

        return view('medicos.edit', compact('medico', 'especialidades'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Medico $medico)
    {
        // Validamos protegiendo el CMP único, excepto para este registro que se está editando
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'cmp' => 'required|string|max:20|unique:medicos,cmp,' . $medico->id,
            'especialidad_id' => 'required|exists:especialidades,id',
        ]);

        // Actualizamos los datos del objeto médico
        $medico->update($request->all());

        return redirect()->route('medicos.index')->with('status', 'Médico actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medico $medico)
    {
        //
    }
}
