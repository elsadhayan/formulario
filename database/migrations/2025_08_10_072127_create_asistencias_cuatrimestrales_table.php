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
    Schema::create('asistencias_cuatrimestrales', function (Blueprint $table) {
        $table->id();
        $table->foreignId('alumno_id')->constrained('alumno')->onDelete('cascade');
        $table->boolean('mes1')->default(0);
        $table->boolean('mes2')->default(0);
        $table->boolean('mes3')->default(0);
        $table->boolean('mes4')->default(0);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asistencias_cuatrimestrales');
    }
};
