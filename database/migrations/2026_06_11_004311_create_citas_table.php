<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            // Relación con el médico seleccionado
            $table->foreignId('medico_id')->constrained('medicos');
            // Campos de negocio estáticos para esta entrega parcial
            $table->date('fecha');
            $table->string('hora');
            $table->string('estado')->default('Pendiente'); // Pendiente, Confirmada [cite: 105, 134]
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
