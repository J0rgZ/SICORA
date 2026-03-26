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
        Schema::create('radios', function (Blueprint $table) {
            $table->id();
            $table->string('nro_serie')->unique();
            $table->string('cod_patrimonial')->unique();
            $table->string('marca')->default('Motorola');
            $table->string('modelo')->default('DEP450');
            $table->enum('estado_operativo', ['Operativo', 'Regular', 'Malo'])->default('Operativo');
            $table->foreignId('area_actual_id')->nullable()->constrained('areas');
            $table->foreignId('responsable_actual_id')->nullable()->constrained('users');
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('radios');
    }
};
