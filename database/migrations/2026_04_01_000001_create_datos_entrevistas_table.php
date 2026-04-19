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
        if (!Schema::hasTable('datos_entrevistas')) {
            Schema::create('datos_entrevistas', function (Blueprint $table) {
                $table->id();
                
                // Relación con la cita (ÚNICA por cita)
                $table->foreignId('cita_id')->constrained()->onDelete('cascade');
                
                // Aquí guardaremos TODAS las respuestas en formato JSON
                // Esto incluye: Datos personales, Familiares, Trabajos y Respuestas del cuestionario
                $table->json('respuestas_formulario')->nullable();
                
                // Campos adicionales si quieres tener datos separados (opcional, pero recomendado para reportes rápidos)
                $table->string('evaluado_nombre')->nullable();
                $table->string('evaluado_dni')->nullable();
                $table->text('direccion')->nullable();
                $table->string('telefono')->nullable();
                
                $table->timestamps();
                
                // Índice para buscar rápido por cita
                $table->index('cita_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('datos_entrevistas');
    }
};
