<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Cuenta del Administrador (Acceso a los CRUDs)
        User::create([
            'name' => 'Admin Principal',
            'email' => 'admin@clinicads.com',
            'password' => Hash::make('password123'), // Contraseña fácil para tu expo
            'rol' => 'administrador',
        ]);

        // 2. Cuenta del Doctor (Acceso a Gestión de Horarios)
        User::create([
            'name' => 'Dr. Carlos Díaz',
            'email' => 'doctor@clinicads.com',
            'password' => Hash::make('password123'),
            'rol' => 'doctor',
        ]);

        // 3. Cuenta de un Paciente de prueba (Acceso a Gestión de Citas)
        User::create([
            'name' => 'Paciente de Prueba',
            'email' => 'paciente@clinicads.com',
            'password' => Hash::make('password123'),
            'rol' => 'paciente',
        ]);
    }
}
