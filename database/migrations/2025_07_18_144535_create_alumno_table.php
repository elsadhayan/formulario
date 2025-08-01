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
        Schema::create('alumno', function (Blueprint $table) {
            $table->id();
            $table->string('apellido_paterno');
            $table->string('apellido_materno');
            $table->string('nombres');
            $table->date('fecha_nacimiento');
            $table->integer('edad');
            $table->string('sexo');
            $table->string('numero_telefono');
            $table->string('numero_casa')->nullable();
            $table->string('taller_cultural')->nullable();

            // Relaciones foráneas
           $table->foreignId('usuario_id')->constrained('usuario')->onDelete('cascade');
$table->foreignId('tutor_id')->constrained('tutor')->onDelete('cascade');
$table->foreignId('academico_id')->nullable()->constrained('alumno_academico')->onDelete('set null');
$table->foreignId('taller_id')->nullable()->constrained('talleres')->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumno');
    }
};
