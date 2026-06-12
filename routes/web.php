<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\EspecialidadController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\SedeController;
use App\Http\Controllers\CitaController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    // Buscamos las citas del paciente logueado cargando la relación del médico y su especialidad
    $citas = \App\Models\Cita::where('user_id', \Illuminate\Support\Facades\Auth::id())
        ->with('medico.especialidad')
        ->get();

    return view('dashboard', compact('citas'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {

    Route::get('/especialidades', [EspecialidadController::class, 'index'])
        ->name('especialidades.index');

    Route::get('/especialidades/create', [EspecialidadController::class, 'create'])
        ->name('especialidades.create');

    Route::post('/especialidades', [EspecialidadController::class, 'store'])
        ->name('especialidades.store');

    Route::get('/especialidades/{especialidad}/edit', [EspecialidadController::class, 'edit'])
        ->name('especialidades.edit');

    Route::put('/especialidades/{especialidad}', [EspecialidadController::class, 'update'])
        ->name('especialidades.update');

    Route::get('/medicos', [MedicoController::class, 'index'])
        ->name('medicos.index');

    Route::get('/medicos/create', [MedicoController::class, 'create'])
        ->name('medicos.create');

    Route::post('/medicos', [MedicoController::class, 'store'])
        ->name('medicos.store');

    Route::get('/medicos/{medico}/edit', [MedicoController::class, 'edit'])
        ->name('medicos.edit');

    Route::put('/medicos/{medico}', [MedicoController::class, 'update'])
        ->name('medicos.update');

    Route::get('/sedes', [SedeController::class, 'index'])
        ->name('sedes.index');

    Route::get('/sedes/create', [SedeController::class, 'create'])
        ->name('sedes.create');

    Route::post('/sedes', [SedeController::class, 'store'])
        ->name('sedes.store');

    Route::get('/sedes/{sede}/edit', [SedeController::class, 'edit'])
        ->name('sedes.edit');

    Route::put('/sedes/{sede}', [SedeController::class, 'update'])
        ->name('sedes.update');

    // --- RUTAS DEL PROCESO PRINCIPAL: GESTIÓN DE CITAS ---
    Route::get('/reservar-cita', [CitaController::class, 'create'])->name('citas.create');

    Route::post('/reservar-cita', [CitaController::class, 'store'])->name('citas.store');

    Route::get('/especialidades/{id}/medicos', [CitaController::class, 'getMedicosByEspecialidad']);
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__ . '/auth.php';
