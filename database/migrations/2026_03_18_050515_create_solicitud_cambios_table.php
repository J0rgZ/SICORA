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
        Schema::create('solicitudes_cambio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('radio_id')->constrained('radios');
            $table->foreignId('usuario_actual_id')->constrained('users');
            $table->string('nuevo_dni');
            $table->string('nuevo_nombre');
            $table->foreignId('nueva_area_id')->constrained('areas');
            $table->enum('estado', ['pendiente', 'procesado'])->default('pendiente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitudes_cambio');
    }
};
