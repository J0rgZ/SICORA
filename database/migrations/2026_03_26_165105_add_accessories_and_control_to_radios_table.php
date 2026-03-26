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
        Schema::table('radios', function (Blueprint $table) {
            $table->string('proyecto_origen')->nullable()->after('estado_operativo');
            $table->enum('estado_control', ['En OTI', 'Prestado', 'Asignado', 'En Patrimonio'])->default('En OTI')->after('responsable_actual_id');
            $table->boolean('inc_bateria')->default(true)->after('estado_control');
            $table->boolean('inc_antena')->default(true)->after('inc_bateria');
            $table->boolean('inc_cargador')->default(true)->after('inc_antena');
            $table->boolean('inc_power_supply')->default(true)->after('inc_cargador');
            $table->boolean('inc_belt_clip')->default(true)->after('inc_power_supply');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('radios', function (Blueprint $table) {
            $table->dropColumn([
                'proyecto_origen',
                'estado_control',
                'inc_bateria',
                'inc_antena',
                'inc_cargador',
                'inc_power_supply',
                'inc_belt_clip'
            ]);
        });
    }
};
