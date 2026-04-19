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
        Schema::table('citas', function (Blueprint $table) {
            if (!Schema::hasColumn('citas', 'config_informe_id')) {
                $table->unsignedBigInteger('config_informe_id')->nullable()->after('tipo_evaluacion_id');
                $table->foreign('config_informe_id', 'fk_cita_config_informe')
                    ->references('id')
                    ->on('config_informes')
                    ->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('citas', function (Blueprint $table) {
            if (Schema::hasColumn('citas', 'config_informe_id')) {
                $table->dropForeign('fk_cita_config_informe');
                $table->dropColumn('config_informe_id');
            }
        });
    }
};
