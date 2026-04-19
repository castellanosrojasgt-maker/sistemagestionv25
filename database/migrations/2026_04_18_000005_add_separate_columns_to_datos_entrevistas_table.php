<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('datos_entrevistas', function (Blueprint $table) {
            // === COLUMNAS DE DATOS POR ÁREA (JSON separado) ===
            if (!Schema::hasColumn('datos_entrevistas', 'datos_personales')) {
                $table->json('datos_personales')->nullable()->after('respuestas_formulario')
                      ->comment('Datos personales: nombre, dpi, fecha_nacimiento, etc.');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'familiares')) {
                $table->json('familiares')->nullable()->after('datos_personales')
                      ->comment('Array de familiares: [{nombre, parentesco, vive_con_el, ...}]');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'academicos')) {
                $table->json('academicos')->nullable()->after('familiares')
                      ->comment('Array de estudios: [{institucion, titulo, fecha_inicio, fecha_fin, ...}]');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'experiencia_laboral')) {
                $table->json('experiencia_laboral')->nullable()->after('academicos')
                      ->comment('Array de experiencias: [{empresa, puesto, fecha_inicio, fecha_fin, salario, ...}]');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'deudas')) {
                $table->json('deudas')->nullable()->after('experiencia_laboral')
                      ->comment('Array de deudas: [{acreedor, monto, tipo, estado, ...}]');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'referencias_personales')) {
                $table->json('referencias_personales')->nullable()->after('deudas')
                      ->comment('Array de referencias: [{nombre, telefono, relacion, ...}]');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'antecedentes')) {
                $table->json('antecedentes')->nullable()->after('referencias_personales')
                      ->comment('Antecedentes policiales, judiciales, etc.');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'vivienda')) {
                $table->json('vivienda')->nullable()->after('antecedentes')
                      ->comment('Información de vivienda: tipo, direccion, tiempo_viviendo, ...');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'salud')) {
                $table->json('salud')->nullable()->after('vivienda')
                      ->comment('Información médica: enfermedades, medicamentos, discapacidades, ...');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'otros_ingresos')) {
                $table->json('otros_ingresos')->nullable()->after('salud')
                      ->comment('Fuentes adicionales de ingresos');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'preguntas_adicionales')) {
                $table->json('preguntas_adicionales')->nullable()->after('otros_ingresos')
                      ->comment('Respuestas a preguntas dinámicas de la plantilla');
            }
            
            // === COLUMNAS DE AUTO-SAVE POR ÁREA (independiente) ===
            if (!Schema::hasColumn('datos_entrevistas', 'autosave_datos_personales')) {
                $table->json('autosave_datos_personales')->nullable()->after('preguntas_adicionales')
                      ->comment('Auto-save de datos personales');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'autosave_familiares')) {
                $table->json('autosave_familiares')->nullable()->after('autosave_datos_personales')
                      ->comment('Auto-save de familiares');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'autosave_academicos')) {
                $table->json('autosave_academicos')->nullable()->after('autosave_familiares')
                      ->comment('Auto-save de académicos');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'autosave_experiencia_laboral')) {
                $table->json('autosave_experiencia_laboral')->nullable()->after('autosave_academicos')
                      ->comment('Auto-save de experiencia laboral');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'autosave_deudas')) {
                $table->json('autosave_deudas')->nullable()->after('autosave_experiencia_laboral')
                      ->comment('Auto-save de deudas');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'autosave_referencias_personales')) {
                $table->json('autosave_referencias_personales')->nullable()->after('autosave_deudas')
                      ->comment('Auto-save de referencias');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'autosave_antecedentes')) {
                $table->json('autosave_antecedentes')->nullable()->after('autosave_referencias_personales')
                      ->comment('Auto-save de antecedentes');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'autosave_vivienda')) {
                $table->json('autosave_vivienda')->nullable()->after('autosave_antecedentes')
                      ->comment('Auto-save de vivienda');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'autosave_salud')) {
                $table->json('autosave_salud')->nullable()->after('autosave_vivienda')
                      ->comment('Auto-save de salud');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'autosave_otros_ingresos')) {
                $table->json('autosave_otros_ingresos')->nullable()->after('autosave_salud')
                      ->comment('Auto-save de otros ingresos');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'autosave_preguntas_adicionales')) {
                $table->json('autosave_preguntas_adicionales')->nullable()->after('autosave_otros_ingresos')
                      ->comment('Auto-save de preguntas adicionales');
            }
            
            // === METADATA DE ESTADO ===
            if (!Schema::hasColumn('datos_entrevistas', 'pre_entrevista_completada_at')) {
                $table->timestamp('pre_entrevista_completada_at')->nullable()->after('autosave_preguntas_adicionales')
                      ->comment('Fecha/hora cuando se completó la pre-entrevista');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'entrevista_guardada_at')) {
                $table->timestamp('entrevista_guardada_at')->nullable()->after('pre_entrevista_completada_at')
                      ->comment('Fecha/hora cuando se guardó la entrevista final');
            }
            
            if (!Schema::hasColumn('datos_entrevistas', 'ultima_modificacion')) {
                $table->timestamp('ultima_modificacion')->useCurrent()->useCurrentOnUpdate()
                      ->comment('Última modificación en cualquier área');
            }
            
            // Nota: respuestas_formulario y autosave_data se mantienen para compatibilidad
            // Se pueden eliminar en una migración futura después de la transición
        });
    }

    public function down(): void
    {
        Schema::table('datos_entrevistas', function (Blueprint $table) {
            // Eliminar nuevas columnas solo si existen
            $columns = [
                'datos_personales', 'familiares', 'academicos', 'experiencia_laboral',
                'deudas', 'referencias_personales', 'antecedentes', 'vivienda', 'salud',
                'otros_ingresos', 'preguntas_adicionales',
                'autosave_datos_personales', 'autosave_familiares', 'autosave_academicos',
                'autosave_experiencia_laboral', 'autosave_deudas', 'autosave_referencias_personales',
                'autosave_antecedentes', 'autosave_vivienda', 'autosave_salud',
                'autosave_otros_ingresos', 'autosave_preguntas_adicionales',
                'pre_entrevista_completada_at', 'entrevista_guardada_at', 'ultima_modificacion'
            ];
            
            $existingColumns = [];
            foreach ($columns as $column) {
                if (Schema::hasColumn('datos_entrevistas', $column)) {
                    $existingColumns[] = $column;
                }
            }
            
            if (!empty($existingColumns)) {
                $table->dropColumn($existingColumns);
            }
        });
    }
};