<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\User;
use App\Models\CatTipoProceso;
use App\Models\CatTipoPrueba;
use App\Models\CatTipoEntrevista;
use App\Models\CatTipoEvaluacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CitaController extends Controller
{
    /**
     * Display a listing of the resource.
     * LÓGICA CLAVE: Filtra las citas según el rol del usuario logueado.
     */
        public function index(Request $request)
    {
        $user = Auth::user();
        
        // Consulta base
        $query = Cita::with(['usuarioAsignado', 'tipoProceso']);

        // FILTRO POR ROL
        if ($user->rol === 'ADMIN') {
            // Admin ve TODO, puede filtrar por fecha si quiere
            if ($request->has('fecha')) {
                $query->whereDate('fecha_hora_programada', $request->fecha);
            }
        } elseif ($user->rol === 'AGENDADOR') {
            // 👉 El Agendador ve TODO para gestionar la agenda global.
            // No aplicamos filtros restrictivos, solo deja que la consulta base continúe.
        } elseif (in_array($user->rol, ['POLIGRAFISTA', 'ENTREVISTADOR'])) {
            // Poligrafistas solo ven SUS citas asignadas
            $query->where('asignado_a', $user->id);
        } elseif ($user->rol === 'RECEPCIONISTA') {
            // Recepción ve las que están pendientes de llegada o en proceso inicial
            $query->whereIn('estado_actual', ['PROGRAMADO', 'PENDIENTE_LLEGADA', 'EN_BIOMETRIA']);
        } else {
            // Otros roles no ven nada
            $query->where('id', 0); 
        }

        // Ordenamiento final único para todos: de la más próxima a la más lejana
        $citas = $query->orderBy('fecha_hora_programada', 'asc')->paginate(15);

        return view('citas.index', compact('citas'));
    }
    /**
     * Show the form for creating a new resource.
     * Solo Admin y Agendadores deberían ver esto usualmente.
     */
    public function create()
    {
        // Cargar catálogos para el formulario
        $tiposProceso = CatTipoProceso::where('activo', 1)->get();
        $tiposPrueba = CatTipoPrueba::where('activo', 1)->get();
        $tiposEntrevista = CatTipoEntrevista::where('activo', 1)->get();
        $tiposEvaluacion = CatTipoEvaluacion::where('activo', 1)->get();
        $poligrafistas = User::where('rol', 'POLIGRAFISTA')->where('activo', 1)->get();
        
        // Cargar formatos activos para el selector
        $formatos = \App\Models\ConfigInforme::where('activo', 1)
            ->orderBy('nombre_plantilla')
            ->get();

        return view('citas.create', compact(
            'tiposProceso', 'tiposPrueba', 'tiposEntrevista',
            'tiposEvaluacion', 'poligrafistas', 'formatos'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validación básica de datos (Agregados tipo_evaluacion_id y link_reunion)
        $validated = $request->validate([
            'evaluado_nombre' => 'required|string|max:150',
            'evaluado_dni' => 'required|string|max:20',
            'empresa' => 'required|string|max:150',
            'fecha_hora_programada' => 'required|date|after:now',
            'tipo_proceso_id' => 'required|exists:cat_tipos_proceso,id',
            'tipo_prueba_id' => 'required|exists:cat_tipos_prueba,id',
            'tipo_evaluacion_id' => 'required|exists:cat_tipos_evaluacion,id',
            'config_informe_id' => 'required|exists:config_informes,id', // 👈 Formato de informe
            'asignado_a' => 'nullable|exists:usuarios,id',
            'notas_empresa' => 'nullable|string',
            'observaciones' => 'nullable|string',
            'link_reunion' => 'nullable|url|max:500',
        ]);

        // 2. LÓGICA CONDICIONAL PARA EVALUACIÓN VIRTUAL
        // Obtenemos el nombre del tipo de evaluación seleccionado
        $tipoEvaluacion = CatTipoEvaluacion::find($validated['tipo_evaluacion_id']);
        
        if ($tipoEvaluacion) {
            $nombreEval = strtolower($tipoEvaluacion->nombre);
            
            // Si el nombre contiene "virtual", exigimos el link
            if (strpos($nombreEval, 'virtual') !== false) {
                if (empty($validated['link_reunion'])) {
                    return redirect()->back()
                        ->withErrors(['link_reunion' => 'El link de la reunión es OBLIGATORIO para evaluaciones virtuales.'])
                        ->withInput();
                }
            } else {
                // Si NO es virtual, forzamos que el link sea null (limpieza de datos)
                $validated['link_reunion'] = null;
            }
        }

        // 3. OBTENER DURACIÓN DEL PROCESO SELECCIONADO
        $tipoProceso = CatTipoProceso::find($validated['tipo_proceso_id']);
        $duracionMinutos = $tipoProceso ? $tipoProceso->duracion_estimada_min : 60; // Usa 60 si es null
        
        // Calculamos la hora de fin estimada de la NUEVA cita
        $horaInicioNueva = \Carbon\Carbon::parse($validated['fecha_hora_programada']);
        $horaFinNueva = $horaInicioNueva->copy()->addMinutes($duracionMinutos);

        // 4. VALIDAR CONFLICTOS DE HORARIO (Solo si hay poligrafista asignado)
        if (!empty($validated['asignado_a'])) {
            $poliId = $validated['asignado_a'];
            $fechaDia = $horaInicioNueva->format('Y-m-d');

            // Buscar citas del mismo poligrafista en el mismo día que NO estén canceladas
            $citasExistentes = Cita::where('asignado_a', $poliId)
                ->whereDate('fecha_hora_programada', $fechaDia)
                ->whereNotIn('estado_actual', ['CANCELADO'])
                ->with('tipoProceso') // Cargar relación para obtener duración
                ->get();

            foreach ($citasExistentes as $citaExistente) {
                // Calcular hora de fin de la cita existente
                $duracionExistente = $citaExistente->tipoProceso->duracion_estimada_min ?? 60;
                $inicioExistente = \Carbon\Carbon::parse($citaExistente->fecha_hora_programada);
                $finExistente = $inicioExistente->copy()->addMinutes($duracionExistente);

                // LÓGICA DE SOLAPAMIENTO:
                // Hay conflicto si: (Inicio Nueva < Fin Existente) Y (Fin Nueva > Inicio Existente)
                if ($horaInicioNueva < $finExistente && $horaFinNueva > $inicioExistente) {
                    return redirect()->back()
                        ->withErrors(['fecha_hora_programada' => 
                            "Conflicto de horario: El poligrafista ya tiene una cita programada desde las " . 
                            $inicioExistente->format('H:i') . " hasta las " . 
                            $finExistente->format('H:i') . " (Candidato: " . $citaExistente->evaluado_nombre . ")."
                        ])
                        ->withInput();
                }
            }
            
            // 5. VALIDACIÓN DE CARGA DIARIA (Opcional - Límite suave)
            $totalCitasDia = $citasExistentes->count();
            $limiteDiarioSugerido = 6; // Ajustable según tu operación real
            
            if ($totalCitasDia >= $limiteDiarioSugerido) {
                 session()->flash('warning_carga', 
                    "Atención: Este poligrafista ya tiene $totalCitasDia citas ese día. Verifique la carga laboral."
                 );
            }
        }

        // 6. Si todo está bien (sin conflictos), guardar la cita
        $validated['token_pre_entrevista'] = \Str::uuid();
        $validated['estado_actual'] = 'PROGRAMADO';
        $validated['estado_admin'] = 'PROGRAMADO';

        Cita::create($validated);

        return redirect()->route('citas.index')
            ->with('success', 'Cita creada exitosamente. Sin conflictos de horario.');
    }

    /**
     * Display the specified resource.
     * Aquí iremos luego para ver el detalle y la entrevista
     */
            public function show(Cita $cita)
    {
        $user = Auth::user();

        // 1. El ADMIN ve todo siempre.
        if ($user->rol === 'ADMIN') {
            // Permitido
        } 
        // 2. El AGENDADOR también ve todo (para poder supervisar la agenda global).
        elseif ($user->rol === 'AGENDADOR') {
            // Permitido
        }
        // 3. El POLIGRAFISTA/ENTREVISTADOR solo ve las suyas.
        elseif (in_array($user->rol, ['POLIGRAFISTA', 'ENTREVISTADOR'])) {
            if ($cita->asignado_a !== $user->id) {
                abort(403, 'No tienes permiso para ver esta cita. Solo puedes ver las asignadas a ti.');
            }
        }
        // 4. RECEPCIONISTA ve las que están en estados iniciales.
        elseif ($user->rol === 'RECEPCIONISTA') {
            if (!in_array($cita->estado_actual, ['PROGRAMADO', 'PENDIENTE_LLEGADA', 'EN_BIOMETRIA'])) {
                abort(403, 'No tienes permiso para ver esta cita en este estado.');
            }
        }
        else {
            // Otros roles no ven nada
            abort(403, 'Acceso denegado.');
        }

        // Cargar relaciones necesarias
        $cita->load(['usuarioAsignado', 'tipoProceso', 'tipoPrueba', 'tipoEvaluacion', 'historialEstados.usuario']);

        return view('citas.show', compact('cita'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cita $cita)
    {
        // Cargar formatos activos para el selector
        $formatos = \App\Models\ConfigInforme::where('activo', 1)
            ->orderBy('nombre_plantilla')
            ->get();
            
        // Cargar catálogos para el formulario
        $tiposProceso = CatTipoProceso::where('activo', 1)->get();
        $poligrafistas = User::where('rol', 'POLIGRAFISTA')->where('activo', 1)->get();

        return view('citas.edit', compact('cita', 'formatos', 'tiposProceso', 'poligrafistas'));
    }

        /**
     * Update the specified resource in storage.
     */
        public function update(Request $request, Cita $cita)
    {
        $user = Auth::user(); // 👈 Obtenemos el usuario actual

        // 1. Validación básica
        $validated = $request->validate([
            'evaluado_nombre' => 'required|string|max:150',
            'fecha_hora_programada' => 'required|date',
            'asignado_a' => 'nullable|exists:usuarios,id',
            'tipo_evaluacion_id' => 'nullable|exists:cat_tipos_evaluacion,id',
            'config_informe_id' => 'nullable|exists:config_informes,id', // 👈 Formato de informe
            // 👇 CAMBIO: Hacemos el estado opcional en validación para poder controlarlo manualmente
            'estado_actual' => 'nullable|in:PROGRAMADO,PENDIENTE_LLEGADA,EN_ENTREVISTA,EN_TECNICA,PRIORIDAD_GRAFICAS,EN_BIOMETRIA,COMPLETADO,CANCELADO',
            'notas_empresa' => 'nullable|string',
            'observaciones' => 'nullable|string',
            'link_reunion' => 'nullable|url|max:500',
        ]);

        // 👇 BLOQUEO DE SEGURIDAD PARA AGENDADOR
        if ($user->rol === 'AGENDADOR') {
            // Si es agendador, forzamos que el estado NO se actualice, sin importar lo que envíe el request.
            // Mantenemos el estado original de la cita.
            unset($validated['estado_actual']); 
        } else {
            // Si es ADMIN, aseguramos que el estado tenga un valor por defecto si viene null
            if (!isset($validated['estado_actual'])) {
                $validated['estado_actual'] = $cita->estado_actual;
            }
        }

        // 2. Lógica condicional para evaluación virtual
        if (isset($validated['tipo_evaluacion_id'])) {
            $tipoEvaluacion = CatTipoEvaluacion::find($validated['tipo_evaluacion_id']);
            if ($tipoEvaluacion && strpos(strtolower($tipoEvaluacion->nombre), 'virtual') !== false) {
                if (empty($validated['link_reunion'])) {
                     return redirect()->back()
                        ->withErrors(['link_reunion' => 'El link de la reunión es OBLIGATORIO para evaluaciones virtuales.'])
                        ->withInput();
                }
            } else {
                $validated['link_reunion'] = null;
            }
        }

        // 3. VALIDACIÓN DE CONFLICTOS DE HORARIO (Tu código ya está perfecto aquí)
        if (!empty($validated['asignado_a'])) {
            $poliId = $validated['asignado_a'];
            $fechaDia = \Carbon\Carbon::parse($validated['fecha_hora_programada'])->format('Y-m-d');
            
            $tipoProceso = CatTipoProceso::find($cita->tipo_proceso_id); 
            $duracionMinutos = $tipoProceso ? $tipoProceso->duracion_estimada_min : 60;
            
            $horaInicioNueva = \Carbon\Carbon::parse($validated['fecha_hora_programada']);
            $horaFinNueva = $horaInicioNueva->copy()->addMinutes($duracionMinutos);

            $citasExistentes = Cita::where('asignado_a', $poliId)
                ->whereDate('fecha_hora_programada', $fechaDia)
                ->whereNotIn('estado_actual', ['CANCELADO'])
                ->where('id', '!=', $cita->id) 
                ->with('tipoProceso')
                ->get();

            foreach ($citasExistentes as $citaExistente) {
                $duracionExistente = $citaExistente->tipoProceso->duracion_estimada_min ?? 60;
                $inicioExistente = \Carbon\Carbon::parse($citaExistente->fecha_hora_programada);
                $finExistente = $inicioExistente->copy()->addMinutes($duracionExistente);

                if ($horaInicioNueva < $finExistente && $horaFinNueva > $inicioExistente) {
                    return redirect()->back()
                        ->withErrors(['fecha_hora_programada' => 
                            "Conflicto de horario: El poligrafista ya tiene una cita programada desde las " . 
                            $inicioExistente->format('H:i') . " hasta las " . 
                            $finExistente->format('H:i') . " (Candidato: " . $citaExistente->evaluado_nombre . ")."
                        ])
                        ->withInput();
                }
            }
        }

        // 4. Actualizar
        $cita->update($validated);

        return redirect()->route('citas.index')
            ->with('success', 'Cita actualizada correctamente.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cita $cita)
    {
        $cita->delete();
        return redirect()->route('citas.index')
            ->with('success', 'Cita eliminada.');
    }
    /**
     * Obtener datos para el Calendario (API JSON)
     */
     
    public function getEvents(Request $request)
    {
        // FullCalendar envía start y end. A veces vienen con zona horaria, a veces no.
        $start = $request->input('start'); 
        $end = $request->input('end');

        // Consulta base: Traemos TODAS las citas activas (sin filtro de fecha estricto al principio)
        // Esto asegura que si el filtro falla, al menos veamos algo para depurar.
        $query = Cita::with(['usuarioAsignado', 'tipoProceso', 'tipoEvaluacion'])
            ->whereNotIn('estado_actual', ['CANCELADO']);

        // FILTRO DE FECHAS (Más flexible)
        if ($start && $end) {
            // Convertimos a objetos Carbon para manejar zonas horarias correctamente
            $startDate = \Carbon\Carbon::parse($start)->startOfDay();
            $endDate = \Carbon\Carbon::parse($end)->endOfDay();
            
            // Filtramos por rango de fechas (usando whereBetween en la columna datetime)
            $query->whereBetween('fecha_hora_programada', [$startDate, $endDate]);
        }

        $citas = $query->get();
        $events = [];

        foreach ($citas as $cita) {
            // 1. Determinar Color
            $color = '#3b82f6'; // Azul (Presencial)
            
            if ($cita->tipoEvaluacion && str_contains(strtolower($cita->tipoEvaluacion->nombre), 'virtual')) {
                $color = '#8b5cf6'; // Morado (Virtual)
            } elseif ($cita->tipoEvaluacion && str_contains(strtolower($cita->tipoEvaluacion->nombre), 'externo')) {
                $color = '#f97316'; // Naranja (Externo)
            }

            if ($cita->estado_actual == 'COMPLETADO') {
                $color = '#10b981'; // Verde (Completado)
            }

            // 2. Calcular Horas Inicio y Fin
             // 1. Obtenemos la hora de la BD
            $horaInicio = $cita->fecha_hora_programada;
            
                       
            // 3. Calculamos la hora de fin basada en esa hora ya corregida
            $duracion = $cita->tipoProceso ? $cita->tipoProceso->duracion_estimada_min : 60;
            $horaFin = $horaInicio->copy()->addMinutes($duracion);

            
            // 3. Construir el evento
            $events[] = [
                'id' => $cita->id,
                'title' => $cita->evaluado_nombre . ' (' . ($cita->usuarioAsignado ? explode(' ', $cita->usuarioAsignado->nombre)[0] : 'Sin Poli') . ')',
                
                // CLAVE: Usar toIso8601String() para incluir la zona horaria correcta del servidor
                'start' => $horaInicio->format('Y-m-d\TH:i:s'),
                'end' => $horaFin->format('Y-m-d\TH:i:s'),
                
                // IMPORTANTE: Forzar allDay en false para que se muestre la hora
                'allDay' => false, 

                'url' => route('citas.show', $cita->id),
                'backgroundColor' => $color,
                'borderColor' => $color,
                
                'extendedProps' => [
                    'empresa' => $cita->empresa,
                    'proceso' => $cita->tipoProceso->nombre ?? 'N/A',
                    'modalidad' => $cita->tipoEvaluacion ? $cita->tipoEvaluacion->nombre : 'Presencial',
                    'estado' => $cita->estado_actual,
		    'horaTexto' => $horaInicio->format('h:i A'), // Ej: 07:30 AM
                ]
            ];
        }

        return response()->json($events);
    }
    public function calendarView()
    {
        return view('calendario.index');
    }
}