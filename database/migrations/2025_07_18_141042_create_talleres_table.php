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
        Schema::create('talleres', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_taller');
            $table->integer('cupo_maximo');
            $table->integer('cupo_apartado')->default(0);
            $table->date('fecha_inicio');
            $table->date('fecha_final');
            $table->string('horario'); // puede ser "10:00 - 12:00", mejor string
            $table->integer('edad_minima');
            $table->integer('edad_maxima');

            // Relaciones
           $table->foreignId('maestro_id')->constrained('maestros')->onDelete('cascade');
$table->foreignId('salon_id')->nullable()->constrained('salones')->onDelete('set null');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('talleres');
    }
};
