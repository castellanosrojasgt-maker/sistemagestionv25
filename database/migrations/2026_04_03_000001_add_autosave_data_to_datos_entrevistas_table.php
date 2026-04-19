<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Agrega campo autosave_data para guardado automático sin perder el guardado final.
     */
    public function up(): void
    {
        Schema::table('datos_entrevistas', function (Blueprint $table) {
            $table->json('autosave_data')->nullable()->after('respuestas_formulario');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('datos_entrevistas', function (Blueprint $table) {
            $table->dropColumn('autosave_data');
        });
    }
};
