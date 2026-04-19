<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabla para técnicas poligráficas (NO-CODE: el usuario puede agregar/editar desde admin).
     */
    public function up(): void
    {
        Schema::create('tecnicas_poligraficas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique();
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->integer('orden')->default(0);
            $table->timestamps();
        });

        // Datos semilla con las técnicas existentes
        DB::table('tecnicas_poligraficas')->insert([
            ['nombre' => 'Comparación Directa', 'descripcion' => 'Técnica de comparación directa de respuestas', 'activo' => true, 'orden' => 1],
            ['nombre' => 'UTE', 'descripcion' => 'Técnica de Evaluación Unificada', 'activo' => true, 'orden' => 2],
            ['nombre' => 'Conocimiento Culpable', 'descripcion' => 'Técnica de conocimiento culpable', 'activo' => true, 'orden' => 3],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tecnicas_poligraficas');
    }
};
