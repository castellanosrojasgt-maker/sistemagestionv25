<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plantillas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->comment('Nombre descriptivo: "Pre-Empleo Estándar"');
            $table->string('clave')->unique()->comment('Clave única: "PRE_EMPLEO", "RUTINA", etc.');
            $table->text('descripcion')->nullable()->comment('Descripción de la plantilla');
            $table->boolean('activo')->default(true)->comment('¿Plantilla activa?');
            $table->boolean('es_default')->default(false)->comment('¿Es la plantilla por defecto?');
            $table->json('configuracion_extra')->nullable()->comment('Configuración adicional (colores, logos, etc.)');
            $table->timestamps();
            
            // Índices
            $table->index(['activo', 'es_default']);
            $table->index('clave');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plantillas');
    }
};