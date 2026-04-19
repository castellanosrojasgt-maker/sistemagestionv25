<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opciones_campo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campo_id')->constrained('campos_plantilla')->onDelete('cascade');
            $table->string('valor')->comment('Valor a guardar: "padre", "madre", etc.');
            $table->string('etiqueta')->comment('Etiqueta visible: "Padre", "Madre", etc.');
            $table->boolean('es_default')->default(false)->comment('¿Es la opción por defecto?');
            $table->boolean('activo')->default(true);
            $table->integer('orden')->default(0);
            $table->timestamps();
            
            // Índices
            $table->index(['campo_id', 'orden']);
            $table->index(['campo_id', 'activo', 'es_default']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opciones_campo');
    }
};