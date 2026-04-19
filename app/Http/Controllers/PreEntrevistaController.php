<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\PlantillaNarrativa;
use App\Models\DatosEntrevista;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PreEntrevistaController extends Controller
{
    /**
     * Mostrar el formulario de pre-entrevista al candidato.
     * Se accede mediante un token único (sin login requerido).
     */
    public function mostrarFormulario($token)
    {
        // 1. Buscar la cita con su formato y las preguntas de ese formato
        $cita = Cita::where('token_pre_entrevista', $token)
                    ->with(['tipoProceso', 'tipoPrueba', 'tipoEvaluacion', 'formatoInforme.plantillas', 'datosEntrevista'])
                    ->first();

        // 2. Validar que exista
        if (!$cita) {
            abort(404, 'Token de pre-entrevista no válido o expirado.');
        }

        // 3. Verificar si ya completó la pre-entrevista
        if ($cita->respuestas_json) {
            return view('pre-entrevista.ya-completado', compact('cita'));
        }

        // 4. LÓGICA DE FILTRADO DINÁMICO CON EXCLUSIÓN DE PREGUNTAS
        if ($cita->formatoInforme && $cita->formatoInforme->plantillas->count() > 0) {
            // ✅ Si hay formato asignado, usar SOLO esas preguntas visibles para el candidato
            $preguntas = $cita->formatoInforme->plantillas->filter(function($p) {
                return $p->visible_pre_entrevista && 
                       !in_array($p->plantilla_tipo, ['SOLO_ENTREVISTA', 'VALIDACION_DIA', 'ESTADO_ACTUAL', 'RELEVANTES']);
            });
        } else {
            // ⚠️ Fallback: Si no hay formato, cargar preguntas activas y visibles para el candidato
            $preguntas = PlantillaNarrativa::visiblesParaCandidato()->get();
        }

        // Datos previos (si el candidato ya empezó pero no envió)
        $datosPrevios = $cita->datosEntrevista ? $cita->datosEntrevista->respuestas_formulario : [];
        
        // Datos personales previos (para campos individuales)
        $datosPersonalesPrevios = $cita->datosEntrevista ? $cita->datosEntrevista->datos_personales : [];

        return view('pre-entrevista.formulario', compact(
            'cita', 
            'preguntas', 
            'datosPrevios',
            'datosPersonalesPrevios'
        ));
    }

    /**
     * Guardar las respuestas de la pre-entrevista.
     */
    public function guardarRespuestas(Request $request, $token)
    {
        // 1. Buscar la cita por token
        $cita = Cita::where('token_pre_entrevista', $token)
                    ->with('formatoInforme.plantillas')
                    ->first();

        if (!$cita) {
            abort(404, 'Token de pre-entrevista no válido o expirado.');
        }

        // 2. Validar que no haya respondido ya
        if ($cita->respuestas_json) {
            return redirect()->route('pre.entrevista.form', $token)
                ->with('error', 'Ya has completado esta pre-entrevista.');
        }

        // 3. Obtener preguntas filtradas por el formato
        if ($cita->formatoInforme && $cita->formatoInforme->plantillas->count() > 0) {
            $preguntas = $cita->formatoInforme->plantillas->filter(function($p) {
                return $p->visible_pre_entrevista && 
                       !in_array($p->plantilla_tipo, ['SOLO_ENTREVISTA', 'VALIDACION_DIA', 'ESTADO_ACTUAL', 'RELEVANTES']);
            });
        } else {
            $preguntas = PlantillaNarrativa::visiblesParaCandidato()->get();
        }

        // 4. Validar datos personales básicos
        $validated = $request->validate([
            'evaluado_nombre' => 'required|string|max:255',
            'evaluado_dni' => 'required|string|max:50',
            'direccion' => 'nullable|string|max:500',
            'telefono' => 'nullable|string|max:50',
            'fecha_nacimiento' => 'nullable|date',
            'lugar_nacimiento' => 'nullable|string|max:255',
            'estado_civil' => 'nullable|string|max:50',
            'nacionalidad' => 'nullable|string|max:100',
        ], [
            'evaluado_nombre.required' => 'El nombre completo es obligatorio.',
            'evaluado_dni.required' => 'El DPI/identificación es obligatorio.',
        ]);

        // 5. Procesar familiares
        $familiares = [];
        if ($request->has('familiares')) {
            foreach ($request->input('familiares', []) as $index => $familiar) {
                if (!empty($familiar['nombre'])) {
                    $familiares[] = [
                        'orden' => $index,
                        'nombre' => $familiar['nombre'] ?? '',
                        'parentesco' => $familiar['parentesco'] ?? '',
                        'vive_con_el' => isset($familiar['vive_con_el']) ? 1 : 0,
                        'trabaja_en_empresa' => isset($familiar['trabaja_en_empresa']) ? 1 : 0,
                        'empresa_nombre' => $familiar['empresa_nombre'] ?? '',
                    ];
                }
            }
        }

        // 6. Procesar historial académico
        $academicos = [];
        if ($request->has('academicos')) {
            foreach ($request->input('academicos', []) as $index => $academico) {
                if (!empty($academico['institucion'])) {
                    $academicos[] = [
                        'orden' => $index,
                        'nivel' => $academico['nivel'] ?? '',
                        'institucion' => $academico['institucion'] ?? '',
                        'titulo' => $academico['titulo'] ?? '',
                        'estado' => $academico['estado'] ?? '',
                        'anio_inicio' => $academico['anio_inicio'] ?? '',
                        'anio_fin' => $academico['anio_fin'] ?? '',
                    ];
                }
            }
        }

        // 7. Procesar deudas
        $deudas = [];
        $noTengoDeudas = $request->input('no_tengo_deudas', false);
        
        if ($noTengoDeudas) {
            $deudas = [
                '_no_tengo_deudas' => true,
                '_fecha_declaracion' => now()->toIso8601String(),
            ];
        } elseif ($request->has('deudas')) {
            foreach ($request->input('deudas', []) as $index => $deuda) {
                if (!empty($deuda['tipo_deuda']) && !empty($deuda['monto_total'])) {
                    $deudas[] = [
                        'orden' => $index,
                        'tipo_deuda' => $deuda['tipo_deuda'] ?? '',
                        'monto_total' => $deuda['monto_total'] ?? 0,
                        'cuota_mensual' => $deuda['cuota_mensual'] ?? 0,
                        'fecha_inicio' => $deuda['fecha_inicio'] ?? '',
                        'fecha_fin' => $deuda['fecha_fin'] ?? '',
                        'proposito' => $deuda['proposito'] ?? '',
                        'estado_al_dia' => isset($deuda['estado_al_dia']) && $deuda['estado_al_dia'] == '1',
                        'tiempo_atraso' => $deuda['tiempo_atraso'] ?? '',
                        'nota_poligrafista' => '',
                    ];
                }
            }
        }

        // 8. Procesar experiencias laborales
        $experiencias = [];
        if ($request->has('experiencias')) {
            foreach ($request->input('experiencias', []) as $index => $experiencia) {
                if (!empty($experiencia['empresa'])) {
                    $experiencias[] = [
                        'orden' => $index,
                        'empresa' => $experiencia['empresa'] ?? '',
                        'puesto' => $experiencia['puesto'] ?? '',
                        'fecha_inicio' => $experiencia['fecha_inicio'] ?? '',
                        'fecha_fin' => $experiencia['fecha_fin'] ?? '',
                        'motivo_retiro' => $experiencia['motivo_retiro'] ?? '',
                        'jefe_inmediato' => $experiencia['jefe_inmediato'] ?? '',
                        'salario' => $experiencia['salario'] ?? '',
                    ];
                }
            }
        }

        // 9. Validar y guardar respuestas de preguntas
        $respuestas_preguntas = [];
        foreach ($preguntas as $pregunta) {
            $campo = 'pregunta_' . $pregunta->id;
            $request->validate([
                $campo => 'required|string|max:5000',
            ], [
                $campo . '.required' => 'La pregunta "' . $pregunta->titulo_pregunta . '" es obligatoria.',
            ]);

            $respuestas_preguntas[] = [
                'pregunta_id' => $pregunta->id,
                'pregunta_titulo' => $pregunta->titulo_pregunta,
                'pregunta_tipo' => $pregunta->plantilla_tipo,
                'respuesta' => $request->input($campo),
            ];
        }

        // 10. Estructurar TODOS los datos en un solo JSON
        $todosLosDatos = [
            'datos_personales' => [
                'nombre' => $validated['evaluado_nombre'],
                'dni' => $validated['evaluado_dni'],
                'direccion' => $validated['direccion'] ?? null,
                'telefono' => $validated['telefono'] ?? null,
                'fecha_nacimiento' => $validated['fecha_nacimiento'] ?? null,
                'lugar_nacimiento' => $validated['lugar_nacimiento'] ?? null,
                'estado_civil' => $validated['estado_civil'] ?? null,
                'nacionalidad' => $validated['nacionalidad'] ?? null,
            ],
            'familiares' => $familiares,
            'academicos' => $academicos,
            'deudas' => $deudas,
            'experiencias' => $experiencias,
            'respuestas_preguntas' => $respuestas_preguntas,
            'metadata' => [
                'fecha_completado' => now()->toIso8601String(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ],
        ];

        // 11. Guardar en la tabla datos_entrevistas
        $datosEntrevista = DatosEntrevista::where('cita_id', $cita->id)->first();

        if ($datosEntrevista) {
            $datosEntrevista->update([
                'respuestas_formulario' => $todosLosDatos,
                'evaluado_nombre' => $validated['evaluado_nombre'],
                'evaluado_dni' => $validated['evaluado_dni'],
                'direccion' => $validated['direccion'] ?? null,
                'telefono' => $validated['telefono'] ?? null,
            ]);
        } else {
            DatosEntrevista::create([
                'cita_id' => $cita->id,
                'respuestas_formulario' => $todosLosDatos,
                'evaluado_nombre' => $validated['evaluado_nombre'],
                'evaluado_dni' => $validated['evaluado_dni'],
                'direccion' => $validated['direccion'] ?? null,
                'telefono' => $validated['telefono'] ?? null,
            ]);
        }

        // 12. Actualizar cita con respuestas
        $cita->update([
            'respuestas_json' => $respuestas_preguntas,
            'estado_actual' => 'PRE_ENTREVISTA_COMPLETADA',
        ]);

        return view('pre-entrevista.confirmacion', compact('cita'));
    }
}