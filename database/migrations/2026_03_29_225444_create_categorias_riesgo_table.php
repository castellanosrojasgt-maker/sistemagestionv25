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
        Schema::create('categorias_riesgo', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Ej: "APROBADO", "RIESGO ALTO"
            $table->text('descripcion_conclusion')->nullable(); // Texto automático del informe
            $table->string('color_etiqueta')->default('gray'); // Para la UI (green, red, orange)
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categorias_riesgo');
    }
};