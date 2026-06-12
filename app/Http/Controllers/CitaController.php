<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Medico;
use App\Models\Especialidad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class CitaController extends Controller
{
    /**
     * Muestra el formulario para reservar una cita
     */
    public function create()
    {
        // Jalamos las especialidades y los médicos cargando su especialidad
        $especialidades = Especialidad::all();
        $medicos = Medico::with('especialidad')->get();

        return view('citas.create', compact('especialidades', 'medicos'));
    }

    /**
     * Guarda la cita médica en la base de datos
     */
    public function store(Request $request)
    {
        // Validamos estrictamente los datos de entrada
        $request->validate([
            'medico_id' => 'required|exists:medicos,id',
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required|string',
        ]);

        // Insertamos el registro unificando al paciente autenticado
        Cita::create([
            'user_id' => Auth::id(), // ID del Paciente logueado
            'medico_id' => $request->medico_id,
            'fecha' => $request->fecha,
            'hora' => $request->hora,
            'estado' => 'Pendiente'
        ]);

        // Redireccionamos simulando la pantalla de confirmación exitosa
        return redirect()->route('dashboard')->with('success', '¡Su cita médica ha sido reservada con éxito!');
    }

    public function getMedicosByEspecialidad($especialidadId)
    {
        // Asumiendo que tu modelo Medico tiene un 'especialidad_id'
        $medicos = Medico::where('especialidad_id', $especialidadId)->get(['id', 'name']);

        return response()->json($medicos);
    }
}
