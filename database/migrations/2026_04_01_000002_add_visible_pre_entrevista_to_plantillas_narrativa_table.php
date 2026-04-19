<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Propósito: Agregar columna para controlar visibilidad de preguntas en pre-entrevista web
     */
    public function up(): void
    {
        Schema::table('plantillas_narrativa', function (Blueprint $table) {
            if (!Schema::hasColumn('plantillas_narrativa', 'visible_pre_entrevista')) {
                // Columna para controlar si la pregunta es visible en la pre-entrevista web
                $table->tinyInteger('visible_pre_entrevista')->unsigned()->default(1)->after('activo')
                      ->comment('1=Visible en web, 0=Solo entrevista presencial');
                
                // Índice para consultas rápidas
                $table->index('visible_pre_entrevista', 'idx_visible_pre_entrevista');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plantillas_narrativa', function (Blueprint $table) {
            if (Schema::hasColumn('plantillas_narrativa', 'visible_pre_entrevista')) {
                $table->dropIndex('idx_visible_pre_entrevista');
                $table->dropColumn('visible_pre_entrevista');
            }
        });
    }
};
