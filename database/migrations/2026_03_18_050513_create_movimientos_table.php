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
        Schema::create('movimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('radio_id')->constrained('radios');
            $table->foreignId('usuario_origen_id')->nullable()->constrained('users');
            $table->foreignId('usuario_destino_id')->constrained('users');
            $table->foreignId('area_destino_id')->constrained('areas');
            $table->enum('tipo_movimiento', ['prestamo', 'devolucion']);
            $table->dateTime('fecha_movimiento');
            $table->foreignId('operador_id')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos');
    }
};
