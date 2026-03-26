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
        Schema::create('transacciones', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo_transaccion', ['ingreso_masivo_oti', 'prestamo_individual', 'prestamo_masivo', 'devolucion', 'reingreso_patrimonio']);
            $table->foreignId('usuario_origen_id')->nullable()->constrained('users');
            $table->foreignId('usuario_destino_id')->nullable()->constrained('users');
            $table->foreignId('area_destino_id')->nullable()->constrained('areas');
            $table->foreignId('operador_id')->constrained('users');
            $table->dateTime('fecha_transaccion');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transacciones');
    }
};
