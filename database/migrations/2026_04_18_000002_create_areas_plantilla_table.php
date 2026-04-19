<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('areas_plantilla', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plantilla_id')->constrained('plantillas')->onDelete('cascade');
            $table->string('nombre')->comment('Nombre del área: "Datos Personales", "Familiares"');
            $table->text('descripcion')->nullable()->comment('Descripción opcional');
            $table->string('columna_bd')->comment('Nombre de la columna en datos_entrevistas: "datos_personales", "familiares"');
            $table->boolean('es_repetible')->default(false)->comment('¿Es array de items? (familiares, deudas, etc.)');
            $table->boolean('es_ficha')->default(true)->comment('¿Tiene su propia pestaña/ficha?');
            $table->boolean('visible_pre_entrevista')->default(true)->comment('¿Visible en pre-entrevista web?');
            $table->boolean('visible_entrevista')->default(true)->comment('¿Visible en entrevista presencial?');
            $table->integer('orden')->default(0)->comment('Orden de visualización');
            $table->boolean('activo')->default(true);
            $table->timestamps();
            
            // Índices y constraints
            $table->unique(['plantilla_id', 'columna_bd'], 'unique_plantilla_columna');
            $table->index(['plantilla_id', 'activo', 'orden']);
            $table->index('columna_bd');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('areas_plantilla');
    }
};