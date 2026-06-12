<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    protected $table = 'citas';

    // Campos permitidos para asignación masiva
    protected $fillable = [
        'user_id',
        'medico_id',
        'fecha',
        'hora',
        'estado'
    ];

    // Relación: Una cita pertenece a un Paciente (Usuario)
    public function paciente()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relación: Una cita pertenece a un Médico
    public function medico()
    {
        return $this->belongsTo(Medico::class, 'medico_id');
    }
}
