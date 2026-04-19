<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campos_plantilla', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_id')->constrained('areas_plantilla')->onDelete('cascade');
            $table->string('nombre_campo')->comment('Key interna: "nombre", "dpi", "parentesco"');
            $table->string('etiqueta')->comment('Label visible: "Nombre completo", "DPI"');
            $table->string('placeholder')->nullable()->comment('Texto de ayuda dentro del input');
            
            // Tipo de campo
            $table->enum('tipo_campo', [
                'texto',
                'textarea',
                'fecha',
                'numero',
                'select',
                'radio',
                'checkbox',
                'checkbox_grupo',
                'si_no_texto',
                'si_no',
                'email',
                'telefono',
                'archivo'
            ])->comment('Tipo de input a renderizar');
            
            // Validación
            $table->boolean('obligatorio')->default(false);
            $table->integer('longitud_minima')->nullable();
            $table->integer('longitud_maxima')->nullable();
            $table->string('patron_regex')->nullable()->comment('Patrón para validación custom');
            $table->string('reglas_personalizadas')->nullable()->comment('Reglas Laravel adicionales: "min:5|max:100"');
            
            // Opciones (para select, radio, checkbox_grupo)
            $table->json('opciones')->nullable()->comment('[{"valor": "padre", "etiqueta": "Padre"}, ...]');
            
            // Comportamiento
            $table->boolean('visible_pre_entrevista')->default(true);
            $table->boolean('visible_entrevista')->default(true);
            $table->boolean('solo_lectura')->default(false)->comment('¿Campo editable o solo lectura?');
            $table->string('depende_de_campo')->nullable()->comment('Campo padre del cual depende');
            $table->json('condicion_visibilidad')->nullable()->comment('{"campo": "trabaja_empresa", "operador": "==", "valor": true}');
            
            // Orden y estado
            $table->integer('orden')->default(0);
            $table->boolean('activo')->default(true);
            
            // Ayuda
            $table->text('texto_ayuda')->nullable()->comment('Tooltip o texto de ayuda');
            
            $table->timestamps();
            
            // Índices
            $table->index(['area_id', 'activo', 'orden']);
            $table->index(['area_id', 'visible_pre_entrevista']);
            $table->index('nombre_campo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campos_plantilla');
    }
};