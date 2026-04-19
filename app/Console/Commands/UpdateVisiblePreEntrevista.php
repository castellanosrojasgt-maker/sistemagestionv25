<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateVisiblePreEntrevista extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'plantillas:update-visibilidad {--force : Ejecutar sin confirmación}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Actualiza la visibilidad de preguntas para pre-entrevista web según estándares de poligrafía';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Verificando estructura de la tabla...');

        // Verificar si la columna existe
        $columnExists = DB::select("SHOW COLUMNS FROM plantillas_narrativa LIKE 'visible_pre_entrevista'");
        
        if (empty($columnExists)) {
            $this->error('❌ La columna "visible_pre_entrevista" no existe. Ejecuta primero la migración:');
            $this->warn('   php artisan migrate');
            return 1;
        }

        $this->info('✅ Columna "visible_pre_entrevista" encontrada.');

        if (!$this->option('force')) {
            if (!$this->confirm('¿Estás seguro de actualizar la visibilidad de las preguntas? Esto afectará la pre-entrevista web.')) {
                $this->warn('Operación cancelada por el usuario.');
                return 0;
            }
        }

        $this->info('🔄 Actualizando visibilidad de preguntas...');

        // Contadores
        $updated = 0;
        $total = 0;

        // 1. Preguntas NO visibles (RELEVANTES)
        $this->info('   📌 Marcando preguntas RELEVANTES como NO visibles...');
        $count = DB::table('plantillas_narrativa')
            ->where('plantilla_tipo', 'RELEVANTES')
            ->update(['visible_pre_entrevista' => 0]);
        $updated += $count;
        $this->info("      → {$count} preguntas actualizadas");

        // 2. Preguntas médicas de últimas 24 horas
        $this->info('   📌 Marcando preguntas de consumo (24h) como NO visibles...');
        $count = DB::table('plantillas_narrativa')
            ->where('plantilla_tipo', 'MEDICA')
            ->where(function($q) {
                $q->where('titulo_pregunta', 'like', '%últimas 24 horas%')
                  ->orWhere('titulo_pregunta', 'like', '%24 horas%')
                  ->orWhere('titulo_pregunta', 'like', '%sueño%')
                  ->orWhere('titulo_pregunta', 'like', '%durmió%')
                  ->orWhere('titulo_pregunta', 'like', '%comida%')
                  ->orWhere('titulo_pregunta', 'like', '%ayuno%')
                  ->orWhere('titulo_pregunta', 'like', '%consumo%');
            })
            ->update(['visible_pre_entrevista' => 0]);
        $updated += $count;
        $this->info("      → {$count} preguntas actualizadas");

        // 3. Validación del día y estado actual
        $this->info('   📌 Marcando preguntas de validación del día como NO visibles...');
        $count = DB::table('plantillas_narrativa')
            ->whereIn('plantilla_tipo', ['VALIDACION_DIA', 'ESTADO_ACTUAL', 'SOLO_ENTREVISTA'])
            ->update(['visible_pre_entrevista' => 0]);
        $updated += $count;
        $this->info("      → {$count} preguntas actualizadas");

        // 4. Preguntas con "en esta entrevista", "hoy", etc.
        $this->info('   📌 Marcando preguntas contextuales como NO visibles...');
        $count = DB::table('plantillas_narrativa')
            ->whereNotIn('plantilla_tipo', ['RELEVANTES', 'VALIDACION_DIA', 'ESTADO_ACTUAL', 'SOLO_ENTREVISTA'])
            ->where(function($q) {
                $q->where('titulo_pregunta', 'like', '%en esta entrevista%')
                  ->orWhere('titulo_pregunta', 'like', '%hoy%')
                  ->orWhere('titulo_pregunta', 'like', '%en este momento%')
                  ->orWhere('titulo_pregunta', 'like', '%actualmente%');
            })
            ->update(['visible_pre_entrevista' => 0]);
        $updated += $count;
        $this->info("      → {$count} preguntas actualizadas");

        // 5. Marcar el resto como visibles
        $this->info('   ✅ Marcando preguntas restantes como VISIBLES...');
        
        // Primero obtenemos los IDs de las preguntas que NO deben ser visibles
        $idsNoVisibles = DB::table('plantillas_narrativa')
            ->where(function($q) {
                $q->where('titulo_pregunta', 'like', '%últimas 24 horas%')
                  ->orWhere('titulo_pregunta', 'like', '%24 horas%')
                  ->orWhere('titulo_pregunta', 'like', '%sueño%')
                  ->orWhere('titulo_pregunta', 'like', '%comida%')
                  ->orWhere('titulo_pregunta', 'like', '%en esta entrevista%')
                  ->orWhere('titulo_pregunta', 'like', '%hoy%');
            })
            ->pluck('id')
            ->toArray();
        
        // Luego actualizamos las que no están en esa lista
        $count = DB::table('plantillas_narrativa')
            ->whereNotIn('plantilla_tipo', ['RELEVANTES', 'VALIDACION_DIA', 'ESTADO_ACTUAL', 'SOLO_ENTREVISTA'])
            ->where('visible_pre_entrevista', 0)
            ->whereNotIn('id', $idsNoVisibles)
            ->update(['visible_pre_entrevista' => 1]);
        
        $updated += $count;
        $this->info("      → {$count} preguntas actualizadas");

        // Resumen
        $total = DB::table('plantillas_narrativa')->count();
        $visibles = DB::table('plantillas_narrativa')->where('visible_pre_entrevista', 1)->count();
        $noVisibles = DB::table('plantillas_narrativa')->where('visible_pre_entrevista', 0)->count();

        $this->newLine();
        $this->info('✅ ¡Actualización completada!');
        $this->table(
            ['Estado', 'Cantidad'],
            [
                ['📊 Total de preguntas', $total],
                ['✅ Visibles para web', $visibles],
                ['🔒 Solo entrevista presencial', $noVisibles],
            ]
        );

        $this->info('💡 Ahora las preguntas de tipo RELEVANTES y validación del día solo se mostrarán en la entrevista presencial.');
        $this->info('💡 El poligrafista podrá editar cualquier pregunta durante la entrevista.');

        return 0;
    }
}
