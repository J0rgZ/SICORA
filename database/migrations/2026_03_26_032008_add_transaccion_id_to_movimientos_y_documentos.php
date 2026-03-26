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
            $table->unsignedBigInteger('transaccion_id')->nullable();
            $table->foreign('transaccion_id')->references('id')->on('transacciones')->onDelete('cascade');
        });

        Schema::table('documentos', function (Blueprint $table) {
            $table->unsignedBigInteger('transaccion_id')->nullable();
            $table->foreign('transaccion_id')->references('id')->on('transacciones')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documentos', function (Blueprint $table) {
            $table->dropForeign(['transaccion_id']);
            $table->dropColumn('transaccion_id');
            $table->foreignId('movimiento_id')->nullable(false)->change();
        });

        Schema::table('movimientos', function (Blueprint $table) {
            $table->dropForeign(['transaccion_id']);
            $table->dropColumn('transaccion_id');
        });
    }
};
