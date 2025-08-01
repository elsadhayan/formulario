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
        Schema::create('inscripcion_reinscripcion', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_pago');
            $table->string('periodo');
            $table->date('fecha_inscripcion');
            $table->string('estado');

            // Relaciones
           $table->foreignId('alumno_id')->constrained('alumno')->onDelete('cascade');
$table->foreignId('taller_id')->constrained('talleres')->onDelete('cascade');
$table->foreignId('pago_id')->constrained('pagos')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscripcion_reinscripcion');
    }
};
