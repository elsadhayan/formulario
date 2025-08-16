<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('horarios', function (Blueprint $table) {
            $table->id('id_horario');

            // Relación con maestros (usando 'id' que es la PK de maestros)
            $table->unsignedBigInteger('maestro_id');
            $table->foreign('maestro_id')->references('id')->on('maestros')->onDelete('cascade');

            // Relación con talleres (usando 'id' que es la PK de talleres)
            $table->unsignedBigInteger('taller_id')->nullable();
            $table->foreign('taller_id')->references('id')->on('talleres')->onDelete('cascade');

            // Día de la semana
            $table->string('dia_semana', 15);

            // Horas
            $table->time('hora_inicio');
            $table->time('hora_fin');

            // Grupo
            $table->string('grupo')->nullable();

            // Relación con salones (usando 'id' que es la PK de salones)
            $table->unsignedBigInteger('salon_id')->nullable();
            $table->foreign('salon_id')->references('id')->on('salones')->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('horarios');
    }
};
