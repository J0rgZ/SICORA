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
        Schema::table('movimientos', function (Blueprint $table) {
            $table->date('fecha_retorno_esperada')->nullable()->after('fecha_movimiento');
            $table->date('fecha_retorno_real')->nullable()->after('fecha_retorno_esperada');
            $table->text('condicion_entrega')->nullable()->after('fecha_retorno_real');
            $table->text('condicion_devolucion')->nullable()->after('condicion_entrega');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movimientos', function (Blueprint $table) {
            $table->dropColumn([
                'fecha_retorno_esperada',
                'fecha_retorno_real',
                'condicion_entrega',
                'condicion_devolucion'
            ]);
        });
    }
};
