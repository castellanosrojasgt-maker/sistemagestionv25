<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\DatosEntrevista;
use App\Models\PlantillaNarrativa;
use App\Models\CategoriaRiesgo;
use App\Models\TecnicaPoligrafica;
use App\Models\FamiliarCandidato;
use App\Models\ExperienciaLaboral;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EntrevistaController extends Controller
{
    /**
     * Mostrar el formulario de entrevista (Vista del Poligrafista).
     * Carga TODOS los datos reportados en la pre-entrevista desde el JSON.
     */
    public function edit(Cita $cita)
    {
        // 1. Verificar permisos
        if (Auth::user()->rol === 'POLIGRAFISTA' && $cita->asignado_a !== Auth::id()) {
            abort(403, 'No tienes permiso para editar esta cita.');
        }

        // 2. Obtener o crear el registro de datos de entrevista
        $datos = $cita->datosEntrevista ?? new DatosEntrevista([
            'cita_id' => $cita->id,
            'respuestas_formulario' => []
        ]);

        // 3. DEFINIR FUENTES DE DATOS CON PRIORIDAD ESTRICTA
        $autosaveData = $datos->autosave_data ?? null;
        $respuestasFormulario = $datos->respuestas_formulario ?? [];
        $respuestasPreEntrevista = $cita->respuestas_json ?? [];

        // Determinar qué fuente usar como base
        // PRIORIDAD 1: Guardado Final (respuestas_formulario) - Si tiene respuestas de cuestionario, es la verdad.
        if (is_array($respuestasFormulario) && !empty($respuestasFormulario) && isset($respuestasFormulario['respuestas_preguntas'])) {
            $datosBase = $respuestasFormulario;
        } 
        // PRIORIDAD 2: Auto-guardado (autosave_data) - Solo si no hay guardado final válido.
        elseif (is_array($autosaveData) && !empty($autosaveData) && isset($autosaveData['respuestas_preguntas'])) {
            $datosBase = $autosaveData;
        } 
        // PRIORIDAD 3: Pre-entrevista - Fallback inicial.
        else {
            $datosBase = $this->convertirRespuestasPreEntrevista($respuestasPreEntrevista);
        }

        // Extraer arrays con validación estricta desde la fuente base
        $academicos = isset($datosBase['academicos']) && is_array($datosBase['academicos'])
            ? $datosBase['academicos']
            : [];

        $experiencias = isset($datosBase['experiencias']) && is_array($datosBase['experiencias'])
            ? $datosBase['experiencias']
            : [];

        $familiaresData = isset($datosBase['familiares']) && is_array($datosBase['familiares'])
            ? $datosBase['familiares']
            : [];

        // 4. Cargar preguntas agrupadas por tipo (TODAS las activas, sin filtro de visibilidad web)
        $preguntasPorTipo = PlantillaNarrativa::where('activo', 1)
            ->orderBy('orden_impresion')
            ->get()
            ->groupBy('plantilla_tipo');

        // 4b. Obtener tipos dinámicos para las fichas (NO-CODE: se generan desde BD)
        $tiposPreguntas = PlantillaNarrativa::where('activo', 1)
            ->selectRaw('plantilla_tipo, MIN(orden_impresion) as min_orden')
            ->groupBy('plantilla_tipo')
            ->orderBy('min_orden')
            ->pluck('plantilla_tipo');

        // 5. Cargar categorías de riesgo
        $categorias = CategoriaRiesgo::where('activo', 1)->get();

        // 5b. Cargar técnicas poligráficas (NO-CODE: desde BD)
        $tecnicas = TecnicaPoligrafica::activas()->get();

        return view('entrevistas.editar', compact(
            'cita',
            'datos',
            'datosBase',
            'autosaveData',
            'academicos',
            'experiencias',
            'familiaresData',
            'preguntasPorTipo',
            'tiposPreguntas',
            'categorias',
            'tecnicas'
        ));
    }

    /**
     * Convierte el array de respuestas de pre-entrevista a estructura compatible.
     * Entrada: [{"pregunta_id": 1, "respuesta": "No", "pregunta_tipo": "MEDICA"}, ...]
     * Salida: {"respuestas_preguntas": [{"pregunta_id": 1, "respuesta": "No", "nivel": "normal"}], ...}
     */
    private function convertirRespuestasPreEntrevista(array $respuestasJson): array
    {
        if (empty($respuestasJson) || !is_array($respuestasJson)) {
            return [];
        }

        $resultado = [];
        $respuestasPreguntas = [];

        foreach ($respuestasJson as $item) {
            if (!isset($item['pregunta_id'])) continue;

            // Extraer datos personales si existen
            if (isset($item['datos_personales'])) {
                $resultado['datos_personales'] = $item['datos_personales'];
            }

            // Extraer académicos, experiencias, familiares
            foreach (['academicos', 'experiencias', 'familiares', 'deudas'] as $campo) {
                if (isset($item[$campo])) {
                    $resultado[$campo] = $item[$campo];
                }
            }

            // Construir respuestas estructuradas
            $respuestasPreguntas[] = [
                'pregunta_id' => $item['pregunta_id'],
                'respuesta' => $item['respuesta'] ?? null,
                'nivel' => 'normal',
                'nota_tecnica' => null,
                'validacion' => null,
            ];
        }

        $resultado['respuestas_preguntas'] = $respuestasPreguntas;
        return $resultado;
    }

    /**
     * Auto-guardado: guarda el estado actual del formulario sin afectar el guardado final.
     * Se llama cada 60 segundos desde el frontend.
     */
    public function autosave(Request $request, Cita $cita)
    {
        try {
            // DEBUG: Registrar qué datos llegan
            \Log::info('Autosave recibido', [
                'cita_id' => $cita->id,
                'tiene_datos_personales' => $request->has('datos_personales'),
                'tiene_academicos' => $request->has('academicos'),
                'tiene_tecnica' => $request->has('tecnica_utilizada'),
                'todos_los_campos' => $request->all(),
            ]);

            $datos = $cita->datosEntrevista ?? new DatosEntrevista();
            $datos->cita_id = $cita->id;

            // Recopilar TODOS los datos del formulario
            $autosaveData = [];

            // Datos personales
            if ($request->has('datos_personales')) {
                $autosaveData['datos_personales'] = $request->input('datos_personales');
            }

            // Deudas entrevista
            if ($request->has('deudas_entrevista')) {
                $autosaveData['deudas_entrevista'] = $request->input('deudas_entrevista');
            }

            // Notas de deudas
            if ($request->has('deudas_notas')) {
                $autosaveData['deudas_notas'] = $request->input('deudas_notas');
            }

            // Conclusión financiera
            if ($request->has('conclusion_presion_financiera')) {
                $autosaveData['conclusion_presion_financiera'] = $request->conclusion_presion_financiera;
            }

            // Académicos
            if ($request->has('academicos')) {
                $autosaveData['academicos'] = $request->input('academicos');
            }

            // Experiencias
            if ($request->has('experiencias')) {
                $autosaveData['experiencias'] = $request->input('experiencias');
            }

            // Familiares
            if ($request->has('familiares')) {
                $autosaveData['familiares'] = $request->input('familiares');
            }

            // Configuración
            $autosaveData['tecnica_utilizada'] = $request->tecnica_utilizada;
            $autosaveData['categoria_riesgo_id'] = $request->categoria_riesgo_id;

            // Respuestas de preguntas
            $camposExcluidos = [
                '_token', '_method',
                'datos_personales', 'deudas_entrevista', 'deudas_notas',
                'conclusion_presion_financiera', 'preguntas_titulos',
                'tecnica_utilizada', 'categoria_riesgo_id',
                'academicos', 'experiencias', 'familiares',
            ];
            $respuestasCrudas = $request->except($camposExcluidos);

            // Convertir respuestas planas a estructura de objetos (misma lógica que update)
            $respuestasEstructuradas = [];
            foreach ($respuestasCrudas as $clave => $valor) {
                if (preg_match('/^(respuesta|riesgo|nota_tecnica|validacion)_(\d+)$/', $clave, $matches)) {
                    $tipo = $matches[1];
                    $preguntaId = (int)$matches[2];
                    
                    if (!isset($respuestasEstructuradas[$preguntaId])) {
                        $respuestasEstructuradas[$preguntaId] = [
                            'pregunta_id' => $preguntaId,
                            'respuesta' => null,
                            'nivel' => 'normal',
                            'nota_tecnica' => null,
                            'validacion' => null,
                        ];
                    }
                    
                    if ($tipo === 'respuesta') {
                        $respuestasEstructuradas[$preguntaId]['respuesta'] = $valor;
                    } elseif ($tipo === 'riesgo') {
                        $respuestasEstructuradas[$preguntaId]['nivel'] = $valor;
                    } elseif ($tipo === 'nota_tecnica') {
                        $respuestasEstructuradas[$preguntaId]['nota_tecnica'] = $valor;
                    } elseif ($tipo === 'validacion') {
                        $respuestasEstructuradas[$preguntaId]['validacion'] = $valor;
                    }
                }
            }
            $autosaveData['respuestas_preguntas'] = array_values($respuestasEstructuradas);

            // DEBUG: Registrar qué se va a guardar
            \Log::info('Autosave - Datos a guardar', [
                'keys' => array_keys($autosaveData),
                'tiene_respuestas' => isset($autosaveData['respuestas_preguntas']),
            ]);

            // Guardar SOLO en autosave_data
            $datos->autosave_data = $autosaveData;
            $datos->save();

            return response()->json([
                'success' => true,
                'message' => 'Auto-guardado exitoso',
                'timestamp' => now()->toIso8601String(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Autosave error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Guardar la entrevista completa (Datos corregidos, Deudas admitidas, Notas).
     */
    public function update(Request $request, Cita $cita)
    {
        // 1. Obtener instancia de DatosEntrevista
        $datos = $cita->datosEntrevista ?? new DatosEntrevista();
        $datos->cita_id = $cita->id;

        // Inicializar JSON actual una sola vez
        $jsonActual = $datos->respuestas_formulario ?? [];

        // 2. GUARDAR DATOS PERSONALES EDITABLES (Correcciones del poligrafista)
        if ($request->has('datos_personales')) {
            $dp = $request->input('datos_personales');

            // Actualizar campos indexados en la tabla citas (para reportes rápidos)
            $cita->update([
                'evaluado_nombre' => $dp['nombre'] ?? $cita->evaluado_nombre,
                'evaluado_dni'    => $dp['dni'] ?? $cita->evaluado_dni,
            ]);

            // Fusionar con el JSON existente para no perder otros datos
            $jsonActual['datos_personales'] = array_merge(
                $jsonActual['datos_personales'] ?? [],
                $dp
            );
        }

        // 3. GUARDAR NUEVAS DEUDAS ADMITIDAS EN ENTREVISTA
        if ($request->has('deudas_entrevista')) {
            $deudasExistentes = $jsonActual['deudas'] ?? [];

            // Si era un array asociativo de "no tengo deudas", lo convertimos a array numérico
            if (isset($deudasExistentes['_no_tengo_deudas'])) {
                $deudasExistentes = [];
            } elseif (!is_array($deudasExistentes)) {
                $deudasExistentes = [];
            }

            foreach ($request->input('deudas_entrevista') as $nuevaDeuda) {
                if (!empty($nuevaDeuda['tipo_deuda'])) {
                    // Marcar como admitida en entrevista
                    $nuevaDeuda['admitida_en_entrevista'] = true;
                    $nuevaDeuda['_fecha_admision'] = now()->toIso8601String();
                    $deudasExistentes[] = $nuevaDeuda;
                }
            }

            $jsonActual['deudas'] = $deudasExistentes;
        }

        // 4. GUARDAR NOTAS DE DEUDAS Y CONCLUSIÓN FINANCIERA
        // Notas por deuda específica
        if ($request->has('deudas_notas')) {
            if (isset($jsonActual['deudas']) && is_array($jsonActual['deudas'])) {
                foreach ($jsonActual['deudas'] as &$deuda) {
                    $key = $deuda['tipo_deuda'] ?? null;
                    if ($key && isset($request->deudas_notas[$key])) {
                        $deuda['nota_poligrafista'] = $request->deudas_notas[$key];
                    }
                }
            }
        }

        // Conclusión general
        if ($request->has('conclusion_presion_financiera')) {
            $jsonActual['conclusion_presion_financiera'] = $request->conclusion_presion_financiera;
        }

        // 5. GUARDAR HISTORIAL ACADÉMICO (Editado + Nuevos registros)
        if ($request->has('academicos')) {
            $academicosNuevos = [];

            foreach ($request->input('academicos') as $index => $acad) {
                if (!empty($acad['nivel']) || !empty($acad['institucion'])) {
                    // Si viene de pre-entrevista, preservar campos originales
                    $acadExistente = $jsonActual['academicos'][$index] ?? [];

                    $academicosNuevos[] = array_merge($acadExistente, [
                        'nivel'       => $acad['nivel'] ?? ($acadExistente['nivel'] ?? ''),
                        'institucion' => $acad['institucion'] ?? ($acadExistente['institucion'] ?? ''),
                        'titulo'      => $acadExistente['titulo'] ?? '',
                        'estado'      => $acadExistente['estado'] ?? '',
                        'anio_inicio' => $acadExistente['anio_inicio'] ?? '',
                        'anio_fin'    => $acadExistente['anio_fin'] ?? '',
                    ]);

                    // Si el campo 'detalle' fue editado, extraer datos de ahí
                    if (isset($acad['detalle']) && !empty($acad['detalle'])) {
                        $detalle = $acad['detalle'];
                        // Intentar parsear el formato "Título • Estado (AñoInicio - AñoFin)"
                        if (preg_match('/^(.+?)\s*•\s*(.+?)\s*\((\S+)\s*-\s*(.+?)\)$/', $detalle, $matches)) {
                            $academicosNuevos[count($academicosNuevos) - 1]['titulo'] = trim($matches[1]);
                            $academicosNuevos[count($academicosNuevos) - 1]['estado'] = trim($matches[2]);
                            $academicosNuevos[count($academicosNuevos) - 1]['anio_inicio'] = trim($matches[3]);
                            $academicosNuevos[count($academicosNuevos) - 1]['anio_fin'] = trim($matches[4]);
                        }
                    }
                }
            }

            $jsonActual['academicos'] = $academicosNuevos;
        }

        // 6. GUARDAR EXPERIENCIA LABORAL (Editada + Nuevos registros)
        if ($request->has('experiencias')) {
            $experienciasNuevas = [];

            foreach ($request->input('experiencias') as $index => $exp) {
                if (!empty($exp['empresa']) || !empty($exp['puesto'])) {
                    $expExistente = $jsonActual['experiencias'][$index] ?? [];

                    $experienciasNuevas[] = array_merge($expExistente, [
                        'empresa'        => $exp['empresa'] ?? ($expExistente['empresa'] ?? ''),
                        'puesto'         => $exp['puesto'] ?? ($expExistente['puesto'] ?? ''),
                        'fecha_inicio'   => $exp['fecha_inicio'] ?? ($expExistente['fecha_inicio'] ?? ''),
                        'fecha_fin'      => $exp['fecha_fin'] ?? ($expExistente['fecha_fin'] ?? ''),
                    ]);

                    // Parsear el detalle si fue editado
                    if (isset($exp['detalle']) && !empty($exp['detalle'])) {
                        $detalle = $exp['detalle'];
                        if (preg_match('/Jefe:\s*(.+?)\s*•\s*Salario:\s*(.+?)\s*•\s*Motivo retiro:\s*(.*)$/', $detalle, $matches)) {
                            $experienciasNuevas[count($experienciasNuevas) - 1]['jefe_inmediato'] = trim($matches[1]);
                            $experienciasNuevas[count($experienciasNuevas) - 1]['salario'] = trim($matches[2]);
                            $experienciasNuevas[count($experienciasNuevas) - 1]['motivo_retiro'] = trim($matches[3]);
                        }
                    }
                }
            }

            $jsonActual['experiencias'] = $experienciasNuevas;
        }

        // 7. GUARDAR FAMILIARES (Editados + Nuevos registros)
        if ($request->has('familiares')) {
            $familiaresNuevos = [];

            foreach ($request->input('familiares') as $index => $fam) {
                if (!empty($fam['nombre']) || !empty($fam['parentesco'])) {
                    $famExistente = $jsonActual['familiares'][$index] ?? [];

                    $familiaresNuevos[] = array_merge($famExistente, [
                        'nombre'     => $fam['nombre'] ?? ($famExistente['nombre'] ?? ''),
                        'parentesco' => $fam['parentesco'] ?? ($famExistente['parentesco'] ?? ''),
                    ]);

                    // Parsear el detalle para extraer edad, ocupación, etc.
                    if (isset($fam['detalle']) && !empty($fam['detalle'])) {
                        $detalle = $fam['detalle'];

                        if (preg_match('/Edad:\s*(\d+)/', $detalle, $m)) {
                            $familiaresNuevos[count($familiaresNuevos) - 1]['edad'] = (int)trim($m[1]);
                        }
                        if (preg_match('/Ocupación:\s*(.+)/', $detalle, $m)) {
                            $familiaresNuevos[count($familiaresNuevos) - 1]['ocupacion'] = trim($m[1]);
                        }
                        $familiaresNuevos[count($familiaresNuevos) - 1]['vive_con_el'] = strpos($detalle, '✅ Vive con él') !== false ? 1 : 0;

                        if (preg_match('/Trabaja en:\s*(.+)/', $detalle, $m)) {
                            $familiaresNuevos[count($familiaresNuevos) - 1]['trabaja_en_empresa'] = 1;
                            $familiaresNuevos[count($familiaresNuevos) - 1]['empresa_nombre'] = trim($m[1]);
                        }
                    }
                }
            }

            $jsonActual['familiares'] = $familiaresNuevos;
        }

        // 8. GUARDAR RESPUESTAS DE PREGUNTAS Y TÍTULOS EDITADOS
        $camposExcluidos = [
            '_token', '_method',
            'datos_personales', 'deudas_entrevista', 'deudas_notas',
            'conclusion_presion_financiera', 'preguntas_titulos',
            'tecnica_utilizada', 'categoria_riesgo_id', 'conclusion_poligrafista',
            'academicos', 'experiencias', 'familiares',
        ];

        $respuestasCrudas = $request->except($camposExcluidos);

        // Actualizar títulos de preguntas si se editaron
        if ($request->has('preguntas_titulos')) {
            foreach ($request->preguntas_titulos as $pId => $nuevoTitulo) {
                PlantillaNarrativa::where('id', $pId)->update(['titulo_pregunta' => $nuevoTitulo]);
            }
        }

        // Convertir respuestas planas (respuesta_X, riesgo_X, nota_tecnica_X) a estructura de objetos
        $respuestasEstructuradas = [];
        foreach ($respuestasCrudas as $clave => $valor) {
            // Detectar patrón: respuesta_1, riesgo_1, nota_tecnica_1, validacion_1
            if (preg_match('/^(respuesta|riesgo|nota_tecnica|validacion)_(\d+)$/', $clave, $matches)) {
                $tipo = $matches[1];
                $preguntaId = (int)$matches[2];
                
                // Inicializar objeto si no existe
                if (!isset($respuestasEstructuradas[$preguntaId])) {
                    $respuestasEstructuradas[$preguntaId] = [
                        'pregunta_id' => $preguntaId,
                        'respuesta' => null,
                        'nivel' => 'normal',
                        'nota_tecnica' => null,
                        'validacion' => null,
                    ];
                }
                
                // Asignar valor según el tipo
                if ($tipo === 'respuesta') {
                    $respuestasEstructuradas[$preguntaId]['respuesta'] = $valor;
                } elseif ($tipo === 'riesgo') {
                    $respuestasEstructuradas[$preguntaId]['nivel'] = $valor;
                } elseif ($tipo === 'nota_tecnica') {
                    $respuestasEstructuradas[$preguntaId]['nota_tecnica'] = $valor;
                } elseif ($tipo === 'validacion') {
                    $respuestasEstructuradas[$preguntaId]['validacion'] = $valor;
                }
            }
        }

        // Convertir a array indexado
        $jsonActual['respuestas_preguntas'] = array_values($respuestasEstructuradas);

        // Guardar configuración en el JSON (no hay columnas separadas en la BD)
        $jsonActual['tecnica_utilizada'] = $request->tecnica_utilizada;
        $jsonActual['categoria_riesgo_id'] = $request->categoria_riesgo_id;
        $jsonActual['conclusion_poligrafista'] = $request->conclusion_poligrafista;

        // ESCRIBIR EN BASE DE DATOS
        $datos->respuestas_formulario = $jsonActual;
        $datos->autosave_data = null; // Limpiar auto-save al guardar definitivamente
        $datos->save();

        // 7. Redireccionar con éxito
        return redirect()->route('citas.show', $cita->id)
            ->with('success', '✅ Entrevista guardada correctamente. Se actualizaron datos personales, deudas y respuestas.');
    }
}