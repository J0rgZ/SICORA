<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change enum to include 'guia'
        DB::statement("ALTER TABLE movimientos MODIFY COLUMN tipo_movimiento ENUM('prestamo', 'devolucion', 'guia') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert enum. This could fail if there are rows using 'guia'
        DB::statement("ALTER TABLE movimientos MODIFY COLUMN tipo_movimiento ENUM('prestamo', 'devolucion') NOT NULL");
    }
};
