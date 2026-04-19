<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('🕵️‍♂️ Entrevista Poligráfica: ') . $cita->evaluado_nombre }}
        </h2>
    </x-slot>

    <div class="py-6 pb-28 bg-gray-100 min-h-screen">
        <div class="max-w-[1600px] mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded shadow-sm flex justify-between items-center">
                    <div>
                        <p class="font-bold">✅ ¡Éxito!</p>
                        <p>{{ session('success') }}</p>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900 font-bold">×</button>
                </div>
            @endif

            @php
                // $datosBase ya viene del controller con la prioridad correcta:
                // autosave_data > respuestas_formulario > respuestas_json (pre-entrevista)
                $academicos = isset($datosBase['academicos']) && is_array($datosBase['academicos'])
                    ? $datosBase['academicos']
                    : [];
                $experiencias = isset($datosBase['experiencias']) && is_array($datosBase['experiencias'])
                    ? $datosBase['experiencias']
                    : [];
                $familiaresData = isset($datosBase['familiares']) && is_array($datosBase['familiares'])
                    ? $datosBase['familiares']
                    : [];
            @endphp

            <form method="POST" action="{{ route('entrevistas.actualizar', $cita->id) }}" id="entrevistaForm" onsubmit="return prepararEnvio()">
                @csrf
                @method('PUT')

                <!-- ========================================== -->
                <!-- NAVEGACIÓN DE FICHAS (TABS) - STICKY -->
                <!-- ========================================== -->
                <div class="sticky top-0 z-50 bg-white border-b border-gray-200 shadow-sm mb-6">
                    <div class="flex overflow-x-auto scrollbar-hide gap-1 p-2" id="tabs-container">
                        {{-- Fichas fijas --}}
                        <button type="button" onclick="switchTab('config')" data-tab="config"
                            class="tab-btn flex-shrink-0 px-4 py-2 text-sm font-semibold rounded-lg transition-colors bg-indigo-100 text-indigo-700 border-b-2 border-indigo-500">
                            ⚙️ Configuración
                        </button>
                        <button type="button" onclick="switchTab('datos')" data-tab="datos"
                            class="tab-btn flex-shrink-0 px-4 py-2 text-sm font-semibold rounded-lg transition-colors text-gray-600 hover:bg-gray-100 border-b-2 border-transparent">
                            👤 Datos Personales
                        </button>
                        <button type="button" onclick="switchTab('historial')" data-tab="historial"
                            class="tab-btn flex-shrink-0 px-4 py-2 text-sm font-semibold rounded-lg transition-colors text-gray-600 hover:bg-gray-100 border-b-2 border-transparent">
                            📋 Historial
                        </button>
                        <button type="button" onclick="switchTab('financiero')" data-tab="financiero"
                            class="tab-btn flex-shrink-0 px-4 py-2 text-sm font-semibold rounded-lg transition-colors text-gray-600 hover:bg-gray-100 border-b-2 border-transparent">
                            💰 Financiero
                        </button>

                        {{-- Fichas dinámicas (NO-CODE: se generan desde BD) --}}
                        @foreach($tiposPreguntas as $tipo)
                            <button type="button" onclick="switchTab('tipo-{{ $loop->index }}')" data-tab="tipo-{{ $loop->index }}"
                                class="tab-btn flex-shrink-0 px-4 py-2 text-sm font-semibold rounded-lg transition-colors text-gray-600 hover:bg-gray-100 border-b-2 border-transparent">
                                📄 {{ $tipo }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- CONTENIDO DE LAS FICHAS -->
                <!-- ========================================== -->

                <!-- FICHA 1: Configuración -->
                <div id="tab-config" class="tab-content">
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 border-l-4 border-indigo-500">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <span>⚙️</span> Configuración de la Prueba
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Técnica Utilizada</label>
                                <select name="tecnica_utilizada" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">-- Seleccionar técnica --</option>
                                    @foreach($tecnicas as $tecnica)
                                        @php
                                            $tecnicaActual = $datosBase['tecnica_utilizada'] ?? '';
                                        @endphp
                                        <option value="{{ $tecnica->nombre }}" {{ old('tecnica_utilizada', $tecnicaActual) == $tecnica->nombre ? 'selected' : '' }}>
                                            {{ $tecnica->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Categoría de Riesgo</label>
                                <select name="categoria_riesgo_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">-- Sin asignar --</option>
                                    @foreach($categorias as $cat)
                                        @php
                                            $catActual = $datosBase['categoria_riesgo_id'] ?? '';
                                        @endphp
                                        <option value="{{ $cat->id }}" {{ old('categoria_riesgo_id', $catActual) == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mt-4 flex justify-end">
                            <button type="button" onclick="switchTab('datos')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-6 rounded-lg transition flex items-center gap-2">
                                Siguiente <span>→</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- FICHA 2: Datos Personales -->
                <div id="tab-datos" class="tab-content hidden">
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                                <span>👤</span> Datos Personales (Editables)
                            </h3>
                            <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded font-bold">✏️ Corregir si es necesario</span>
                        </div>

                        @php
                            $dp = $datosBase['datos_personales'] ?? [];
                            $nombre = $dp['nombre'] ?? $cita->evaluado_nombre;
                            $dni = $dp['dni'] ?? $cita->evaluado_dni;
                            $telefono = $dp['telefono'] ?? '';
                            $direccion = $dp['direccion'] ?? '';
                            $fecha_nac = $dp['fecha_nacimiento'] ?? '';
                        @endphp

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-gray-500 uppercase">Nombre Completo</label>
                                <textarea name="datos_personales[nombre]" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 font-medium bg-blue-50" placeholder="Nombre completo del candidato...">{{ old('datos_personales.nombre', $nombre) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase">DPI / Identificación</label>
                                <textarea name="datos_personales[dni]" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 bg-blue-50" placeholder="DPI o identificación...">{{ old('datos_personales.dni', $dni) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase">Teléfono</label>
                                <textarea name="datos_personales[telefono]" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 bg-blue-50" placeholder="Teléfono de contacto...">{{ old('datos_personales.telefono', $telefono) }}</textarea>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-gray-500 uppercase">Dirección Completa</label>
                                <textarea name="datos_personales[direccion]" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 bg-blue-50" placeholder="Dirección completa...">{{ old('datos_personales.direccion', $direccion) }}</textarea>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-gray-500 uppercase">Fecha de Nacimiento</label>
                                <textarea name="datos_personales[fecha_nacimiento]" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 bg-blue-50" placeholder="Fecha de nacimiento...">{{ old('datos_personales.fecha_nacimiento', $fecha_nac) }}</textarea>
                            </div>
                        </div>
                        <div class="mt-4 flex justify-between">
                            <button type="button" onclick="switchTab('config')" class="bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-6 rounded-lg transition flex items-center gap-2">
                                <span>←</span> Anterior
                            </button>
                            <button type="button" onclick="switchTab('historial')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-6 rounded-lg transition flex items-center gap-2">
                                Siguiente <span>→</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- FICHA 3: Historial (Académico, Laboral, Familiar) -->
                <div id="tab-historial" class="tab-content hidden">
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 border-l-4 border-purple-500">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <span>📋</span> Información Reportada en Pre-Entrevista
                        </h3>

                        <!-- Académicos -->
                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-3">
                                <h4 class="text-md font-bold text-indigo-700 flex items-center gap-2">
                                    <span>🎓</span> Historial Académico (<span id="academicos-count">{{ count($academicos) }}</span>)
                                </h4>
                                <button type="button" onclick="agregarAcademico()" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold py-1.5 px-3 rounded shadow transition flex items-center gap-1">
                                    <span>➕</span> Agregar Estudio
                                </button>
                            </div>
                            <div id="academicos-container" class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @foreach($academicos as $index => $acad)
                                <div class="bg-indigo-50 p-3 rounded border border-indigo-100 relative">
                                    <button type="button" onclick="this.parentElement.remove(); actualizarContadores();" class="absolute top-1 right-1 text-red-500 hover:text-red-700 text-xs font-bold leading-none">×</button>
                                    <textarea name="academicos[{{ $index }}][nivel]" rows="2" class="w-full font-bold text-indigo-900 bg-white border border-indigo-200 rounded focus:border-indigo-500 focus:ring-indigo-500 pr-6" placeholder="Nivel académico...">{{ $acad['nivel'] ?? '' }}</textarea>
                                    <textarea name="academicos[{{ $index }}][institucion]" rows="2" class="w-full text-sm text-indigo-700 mt-1 bg-white border border-indigo-200 rounded focus:border-indigo-500 focus:ring-indigo-500" placeholder="Institución...">{{ $acad['institucion'] ?? '' }}</textarea>
                                    <textarea name="academicos[{{ $index }}][detalle]" rows="2" class="w-full text-xs text-indigo-600 mt-1 bg-white border border-indigo-200 rounded focus:border-indigo-500 focus:ring-indigo-500" placeholder="Detalles del estudio...">{{ $acad['titulo'] ?? '' }} • {{ $acad['estado'] ?? '' }} ({{ $acad['anio_inicio'] ?? '' }} - {{ $acad['anio_fin'] ?? '' }})</textarea>
                                </div>
                                @endforeach
                            </div>
                            @if(count($academicos) === 0)
                                <p class="text-gray-500 italic text-sm">No se reportó historial académico en la pre-entrevista.</p>
                            @endif
                        </div>

                        <!-- Experiencia Laboral -->
                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-3">
                                <h4 class="text-md font-bold text-green-700 flex items-center gap-2">
                                    <span>💼</span> Experiencia Laboral (<span id="experiencias-count">{{ count($experiencias) }}</span>)
                                </h4>
                                <button type="button" onclick="agregarExperiencia()" class="bg-green-600 hover:bg-green-700 text-white text-xs font-bold py-1.5 px-3 rounded shadow transition flex items-center gap-1">
                                    <span>➕</span> Agregar Empleo
                                </button>
                            </div>
                            <div id="experiencias-container" class="space-y-2">
                                @foreach($experiencias as $index => $exp)
                                <div class="bg-green-50 p-3 rounded border border-green-100 relative">
                                    <button type="button" onclick="this.parentElement.remove(); actualizarContadores();" class="absolute top-1 right-1 text-red-500 hover:text-red-700 text-xs font-bold leading-none">×</button>
                                    <div class="flex justify-between items-start mb-2 pr-6">
                                        <div class="flex-1 mr-2">
                                            <textarea name="experiencias[{{ $index }}][empresa]" rows="2" class="w-full font-bold text-green-900 bg-white border border-green-200 rounded focus:border-green-500 focus:ring-green-500" placeholder="Empresa...">{{ $exp['empresa'] ?? '' }}</textarea>
                                            <textarea name="experiencias[{{ $index }}][puesto]" rows="2" class="w-full text-sm text-green-700 mt-1 bg-white border border-green-200 rounded focus:border-green-500 focus:ring-green-500" placeholder="Puesto...">{{ $exp['puesto'] ?? '' }}</textarea>
                                        </div>
                                        <div class="text-right text-xs text-green-600">
                                            <textarea name="experiencias[{{ $index }}][fecha_inicio]" rows="2" class="w-full text-xs text-green-600 bg-white border border-green-200 rounded focus:border-green-500 focus:ring-green-500 text-right" placeholder="Fecha inicio...">{{ $exp['fecha_inicio'] ?? '' }}</textarea>
                                            <textarea name="experiencias[{{ $index }}][fecha_fin]" rows="2" class="w-full text-xs text-green-600 mt-1 bg-white border border-green-200 rounded focus:border-green-500 focus:ring-green-500 text-right" placeholder="Fecha fin...">{{ $exp['fecha_fin'] ?? 'Actual' }}</textarea>
                                        </div>
                                    </div>
                                    <textarea name="experiencias[{{ $index }}][detalle]" rows="2" class="w-full text-xs text-green-700 bg-white border border-green-200 rounded focus:border-green-500 focus:ring-green-500" placeholder="Detalles del empleo...">Jefe: {{ $exp['jefe_inmediato'] ?? 'N/A' }} • Salario: {{ $exp['salario'] ?? '0' }} • Motivo retiro: {{ $exp['motivo_retiro'] ?? '' }}</textarea>
                                </div>
                                @endforeach
                            </div>
                            @if(count($experiencias) === 0)
                                <p class="text-gray-500 italic text-sm">No se reportó experiencia laboral en la pre-entrevista.</p>
                            @endif
                        </div>

                        <!-- Familiares -->
                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-3">
                                <h4 class="text-md font-bold text-purple-700 flex items-center gap-2">
                                    <span>👨‍👩‍👧‍👦</span> Familiares Reportados (<span id="familiares-count">{{ count($familiaresData) }}</span>)
                                </h4>
                                <button type="button" onclick="agregarFamiliar()" class="bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold py-1.5 px-3 rounded shadow transition flex items-center gap-1">
                                    <span>➕</span> Agregar Familiar
                                </button>
                            </div>
                            <div id="familiares-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                @foreach($familiaresData as $index => $fam)
                                    <div class="bg-purple-50 p-3 rounded border border-purple-100 relative">
                                        <button type="button" onclick="this.parentElement.remove(); actualizarContadores();" class="absolute top-1 right-1 text-red-500 hover:text-red-700 text-xs font-bold leading-none">×</button>
                                        <textarea name="familiares[{{ $index }}][nombre]" rows="2" class="w-full font-bold text-purple-900 bg-white border border-purple-200 rounded focus:border-purple-500 focus:ring-purple-500 pr-6" placeholder="Nombre del familiar...">{{ $fam['nombre'] ?? '' }}</textarea>
                                        <textarea name="familiares[{{ $index }}][parentesco]" rows="2" class="w-full text-sm text-purple-700 mt-1 bg-white border border-purple-200 rounded focus:border-purple-500 focus:ring-purple-500" placeholder="Parentesco...">{{ $fam['parentesco'] ?? '' }}</textarea>
                                        <textarea name="familiares[{{ $index }}][detalle]" rows="3" class="w-full text-xs text-purple-700 mt-2 bg-white border border-purple-200 rounded focus:border-purple-500 focus:ring-purple-500" placeholder="Detalles del familiar...">@if(isset($fam['edad']) && $fam['edad'])
Edad: {{ $fam['edad'] }}
@endif
@if(isset($fam['ocupacion']) && $fam['ocupacion'])
Ocupación: {{ $fam['ocupacion'] }}
@endif
@if(isset($fam['vive_con_el']) && $fam['vive_con_el'])
✅ Vive con él
@endif
@if(isset($fam['trabaja_en_empresa']) && $fam['trabaja_en_empresa'])
💼 Trabaja en: {{ $fam['empresa_nombre'] ?? 'Empresa' }}
@endif</textarea>
                                    </div>
                                @endforeach
                            </div>
                            @if(count($familiaresData) === 0)
                                <p class="text-gray-500 italic text-sm">No se reportaron familiares en la pre-entrevista.</p>
                            @endif
                        </div>

                        <div class="mt-4 flex justify-between">
                            <button type="button" onclick="switchTab('datos')" class="bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-6 rounded-lg transition flex items-center gap-2">
                                <span>←</span> Anterior
                            </button>
                            <button type="button" onclick="switchTab('financiero')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-6 rounded-lg transition flex items-center gap-2">
                                Siguiente <span>→</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- FICHA 4: Financiero -->
                <div id="tab-financiero" class="tab-content hidden">
                    <div class="bg-white shadow-lg sm:rounded-lg p-6 border-l-4 border-yellow-500">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                                <span>💰</span> Análisis Financiero
                            </h3>
                            <button type="button" onclick="agregarDeudaEntrevista()" class="bg-yellow-600 hover:bg-yellow-700 text-white text-xs font-bold py-1.5 px-3 rounded shadow transition flex items-center gap-1">
                                <span>➕</span> Agregar Deuda (Admisión)
                            </button>
                        </div>

                        @php
                            $deudas = $datosBase['deudas'] ?? [];
                            $noTengoDeudas = isset($deudas['_no_tengo_deudas']) && $deudas['_no_tengo_deudas'];
                            $listaDeudas = collect($deudas)->filter(fn($d) => is_array($d))->values();
                            $totalDeudas = $listaDeudas->sum(fn($d) => floatval($d['monto_total'] ?? 0));
                            $totalCuotas = $listaDeudas->sum(fn($d) => floatval($d['cuota_mensual'] ?? 0));
                            $deudasAtrasadas = $listaDeudas->filter(fn($d) => !($d['estado_al_dia'] ?? true))->count();
                        @endphp

                        @if($noTengoDeudas && $listaDeudas->isEmpty())
                            <div class="bg-green-50 border-2 border-green-300 p-6 rounded-lg text-center">
                                <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-green-100 text-green-600 mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <p class="font-bold text-green-800 text-lg">Declaró: SIN DEUDAS</p>
                                <p class="text-xs text-green-600 mt-1">Fecha: {{ $deudas['_fecha_declaracion'] ?? 'N/A' }}</p>
                                <div class="mt-4 text-left">
                                    <label class="block text-xs font-bold text-gray-700 mb-1">📝 Notas del Poligrafista:</label>
                                    <textarea name="conclusion_presion_financiera" rows="3" class="w-full text-sm border-green-300 rounded focus:ring-green-500 focus:border-green-500" placeholder="¿Es creíble esta declaración? ¿Su estilo de vida coincide?...">{{ old('conclusion_presion_financiera', $datosBase['conclusion_presion_financiera'] ?? '') }}</textarea>
                                </div>
                            </div>
                        @else
                            <div class="grid grid-cols-1 gap-3 mb-4">
                                <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-3 rounded border border-purple-200 text-center">
                                    <p class="text-xs font-bold text-purple-600 uppercase">Total Deudas</p>
                                    <p class="text-xl font-black text-purple-900">Q. {{ number_format($totalDeudas, 2) }}</p>
                                </div>
                                <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-3 rounded border border-blue-200 text-center">
                                    <p class="text-xs font-bold text-blue-600 uppercase">Cuota Mensual</p>
                                    <p class="text-xl font-black text-blue-900">Q. {{ number_format($totalCuotas, 2) }}</p>
                                </div>
                                @if($deudasAtrasadas > 0)
                                <div class="bg-red-50 p-3 rounded border-2 border-red-300 text-center animate-pulse">
                                    <p class="text-xs font-bold text-red-600 uppercase">⚠️ Atrasadas</p>
                                    <p class="text-xl font-black text-red-900">{{ $deudasAtrasadas }}</p>
                                </div>
                                @endif
                            </div>

                            @if($listaDeudas->isNotEmpty())
                            <div class="overflow-x-auto mb-4 max-h-60 overflow-y-auto custom-scrollbar">
                                <table class="min-w-full divide-y divide-gray-200 text-xs">
                                    <thead class="bg-gray-100 sticky top-0">
                                        <tr>
                                            <th class="px-2 py-2 text-left font-bold text-gray-600">Tipo</th>
                                            <th class="px-2 py-2 text-right font-bold text-gray-600">Monto</th>
                                            <th class="px-2 py-2 text-right font-bold text-gray-600">Cuota</th>
                                            <th class="px-2 py-2 text-center font-bold text-gray-600">Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-100">
                                        @foreach($listaDeudas as $index => $deuda)
                                        <tr class="{{ !($deuda['estado_al_dia'] ?? true) ? 'bg-red-50' : '' }}">
                                            <td class="px-2 py-2 font-medium text-gray-800">
                                                {{ $deuda['tipo_deuda'] ?? 'Deuda' }}
                                                @if(isset($deuda['admitida_en_entrevista']) && $deuda['admitida_en_entrevista'])
                                                    <span class="block text-[9px] text-orange-600 font-bold">* Admitida en entrevista</span>
                                                @endif
                                            </td>
                                            <td class="px-2 py-2 text-right text-gray-600">{{ number_format($deuda['monto_total']??0, 0) }}</td>
                                            <td class="px-2 py-2 text-right text-gray-600">{{ number_format($deuda['cuota_mensual']??0, 0) }}</td>
                                            <td class="px-2 py-2 text-center">
                                                @if($deuda['estado_al_dia'] ?? true)
                                                    <span class="text-green-600 font-bold">●</span>
                                                @else
                                                    <span class="text-red-600 font-bold" title="{{ $deuda['tiempo_atraso'] ?? '' }}">●</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @endif

                            <div class="space-y-3 mt-4 pt-4 border-t border-gray-200">
                                <h4 class="text-xs font-bold text-gray-500 uppercase">Notas del Poligrafista</h4>
                                @foreach($listaDeudas as $index => $deuda)
                                <div>
                                    <label class="text-[10px] font-bold text-gray-600 block mb-1">Nota: {{ $deuda['tipo_deuda'] ?? 'Deuda' }} #{{ $index+1 }}</label>
                                    <textarea name="deudas_notas[{{ $deuda['tipo_deuda'] ?? $index }}]" rows="1" class="w-full text-xs border-gray-300 rounded focus:ring-purple-500 focus:border-purple-500" placeholder="Nota...">{{ old('deudas_notas.' . ($deuda['tipo_deuda'] ?? $index), $deuda['nota_poligrafista'] ?? '') }}</textarea>
                                </div>
                                @endforeach
                                <div class="mt-2">
                                    <label class="text-[10px] font-bold text-gray-600 block mb-1">Conclusión Final Presión Financiera</label>
                                    <textarea name="conclusion_presion_financiera" rows="3" class="w-full text-xs border-gray-300 rounded focus:ring-purple-500 focus:border-purple-500" placeholder="Evaluación global...">{{ old('conclusion_presion_financiera', $datosBase['conclusion_presion_financiera'] ?? '') }}</textarea>
                                </div>
                            </div>
                        @endif

                        <div id="deudas-entrevista-container" class="mt-4 space-y-3"></div>

                        <div class="mt-4 flex justify-between">
                            <button type="button" onclick="switchTab('historial')" class="bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-6 rounded-lg transition flex items-center gap-2">
                                <span>←</span> Anterior
                            </button>
                            @if($tiposPreguntas->isNotEmpty())
                                <button type="button" onclick="switchTab('tipo-0')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-6 rounded-lg transition flex items-center gap-2">
                                    Siguiente <span>→</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- FICHAS DINÁMICAS: Preguntas por tipo (NO-CODE) -->
                @foreach($preguntasPorTipo as $tipo => $preguntas)
                    @php
                        $tipoIndex = $tiposPreguntas->search($tipo);
                    @endphp
                    <div id="tab-tipo-{{ $tipoIndex }}" class="tab-content hidden">
                        <div class="bg-white shadow-sm sm:rounded-lg p-6 border-t-4 border-indigo-500">
                            <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                                <span>❓</span> {{ $tipo }}
                                <span class="text-sm font-normal text-gray-500 normal-case ml-2">({{ $preguntas->count() }} preguntas)</span>
                            </h3>

                            <div class="space-y-4">
                                @foreach($preguntas as $p)
                                    @php
                                        $key = 'pregunta_' . $p->id;
                                        $respuestaEncontrada = null;
                                        if(isset($datosBase['respuestas_preguntas']) && is_array($datosBase['respuestas_preguntas'])) {
                                            $respuestaEncontrada = collect($datosBase['respuestas_preguntas'])->firstWhere('pregunta_id', $p->id);
                                        }
                                        $respuestaTexto = $respuestaEncontrada['respuesta'] ?? '';
                                        $detalleKey = "detalle_{$key}";
                                        $valorDetalle = old($detalleKey, $datosBase[$detalleKey] ?? '');
                                        $riesgoGuardado = null;
                                        if(isset($datosBase['semáforo_riesgos'])) {
                                            $riesgoEncontrado = collect($datosBase['semáforo_riesgos'])->firstWhere('pregunta_id', $p->id);
                                            if($riesgoEncontrado) $riesgoGuardado = $riesgoEncontrado['nivel'];
                                        }
                                        $notaTecnica = $riesgoGuardado ? (collect($datosBase['semáforo_riesgos'])->firstWhere('pregunta_id', $p->id)['nota_tecnica'] ?? '') : '';
                                    @endphp

                                    <div class="flex flex-col md:flex-row gap-4 p-4 rounded-lg border transition-colors duration-200
                                        {{ $riesgoGuardado == 'critico' ? 'bg-red-50 border-red-300 ring-1 ring-red-300' :
                                           ($riesgoGuardado == 'atencion' ? 'bg-yellow-50 border-yellow-300 ring-1 ring-yellow-300' : 'bg-white border-gray-200') }}"
                                        id="card-pregunta-{{ $p->id }}">

                                        <div class="flex-1 space-y-3">
                                            <div>
                                                <h4 class="text-base font-bold text-gray-900 leading-snug mb-1">{{ $p->titulo_pregunta }}</h4>
                                                <div class="flex flex-wrap gap-2 mb-2">
                                                    @if(!$p->visible_pre_entrevista)
                                                        <span class="inline-block px-2 py-0.5 text-xs font-bold text-orange-700 bg-orange-100 rounded-full">🔒 Solo Presencial</span>
                                                    @endif
                                                    @if($p->es_riesgo_critico)
                                                        <span class="inline-block px-2 py-0.5 text-xs font-bold text-red-700 bg-red-100 rounded-full">⚠️ Crítica BD</span>
                                                    @endif
                                                </div>
                                                @if(!in_array($tipo, ['MEDICA', 'VICIOS', 'DROGAS', 'ANTECEDENTES', 'LABORAL', 'OTROS']))
                                                <div class="hidden mt-2" id="edit-container-{{ $p->id }}">
                                                    <label class="text-xs font-bold text-indigo-600 uppercase">✏️ Corregir Texto de Pregunta:</label>
                                                    <input type="text" name="preguntas_titulos[{{ $p->id }}]" value="{{ old('preguntas_titulos.' . $p->id, $p->titulo_pregunta) }}" class="w-full text-sm font-medium text-gray-800 border-indigo-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white">
                                                </div>
                                                <button type="button" onclick="toggleEditPregunta({{ $p->id }})" class="text-xs text-indigo-600 hover:text-indigo-800 underline font-medium">✏️ Editar texto de la pregunta</button>
                                                @endif
                                            </div>

                                            <div>
                                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Respuesta dada en Pre-Entrevista</label>
                                                <textarea name="respuesta_{{ $p->id }}" rows="3" class="w-full text-sm rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 bg-blue-50" placeholder="El candidato no respondió esto...">{{ $respuestaTexto }}</textarea>
                                                <p class="text-[10px] text-gray-400 mt-1">Puedes editar esta respuesta si el candidato se corrige.</p>
                                            </div>

                                            <div class="pt-2 border-t border-gray-100">
                                                <p class="text-xs font-bold text-gray-500 mb-2">Validar Respuesta:</p>
                                                <div class="flex gap-4">
                                                    <label class="inline-flex items-center cursor-pointer">
                                                        <input type="radio" name="validacion_{{ $p->id }}" value="si" {{ $respuestaTexto === 'si' ? 'checked' : '' }} class="text-green-600 focus:ring-green-500 h-4 w-4">
                                                        <span class="ml-2 text-sm font-medium text-gray-700">Sí</span>
                                                    </label>
                                                    <label class="inline-flex items-center cursor-pointer">
                                                        <input type="radio" name="validacion_{{ $p->id }}" value="no" {{ $respuestaTexto === 'no' ? 'checked' : '' }} class="text-blue-600 focus:ring-blue-500 h-4 w-4">
                                                        <span class="ml-2 text-sm font-medium text-gray-700">No</span>
                                                    </label>
                                                    <label class="inline-flex items-center cursor-pointer">
                                                        <input type="radio" name="validacion_{{ $p->id }}" value="admision" {{ $respuestaTexto === 'admision' ? 'checked' : '' }} class="text-orange-600 focus:ring-orange-500 h-4 w-4">
                                                        <span class="ml-2 text-sm font-bold text-gray-800">Admisión</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="w-full md:w-48 flex flex-col items-end border-l pl-4 border-gray-100">
                                            <label class="text-[10px] font-bold text-gray-500 uppercase mb-1 text-right">Nivel de Riesgo</label>
                                            <div class="flex gap-1 mb-2">
                                                <button type="button" onclick="setRiesgo({{ $p->id }}, 'normal')" class="p-1 rounded hover:bg-gray-200 {{ $riesgoGuardado == 'normal' || !$riesgoGuardado ? 'bg-gray-200 ring-2 ring-gray-400' : '' }}" title="Normal">⚪</button>
                                                <button type="button" onclick="setRiesgo({{ $p->id }}, 'atencion')" class="p-1 rounded hover:bg-yellow-200 {{ $riesgoGuardado == 'atencion' ? 'bg-yellow-400 ring-2 ring-yellow-600' : '' }}" title="Requiere Atención">🟡</button>
                                                <button type="button" onclick="setRiesgo({{ $p->id }}, 'critico')" class="p-1 rounded hover:bg-red-200 {{ $riesgoGuardado == 'critico' ? 'bg-red-500 ring-2 ring-red-700' : '' }}" title="Riesgo Crítico">🔴</button>
                                            </div>
                                            <input type="hidden" name="riesgo_{{ $p->id }}" id="input-riesgo-{{ $p->id }}" value="{{ $riesgoGuardado ?? 'normal' }}">
                                            <div id="nota-container-{{ $p->id }}" class="w-full mt-2 {{ !$riesgoGuardado ? 'hidden' : '' }}">
                                                <textarea name="nota_tecnica_{{ $p->id }}" rows="2" class="w-full text-xs rounded border-gray-300 focus:ring-red-500 focus:border-red-500" placeholder="Nota técnica del riesgo...">{{ $notaTecnica }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-6 flex justify-between">
                                @if($tipoIndex > 0)
                                    <button type="button" onclick="switchTab('tipo-{{ $tipoIndex - 1 }}')" class="bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-6 rounded-lg transition flex items-center gap-2">
                                        <span>←</span> Anterior
                                    </button>
                                @else
                                    <button type="button" onclick="switchTab('financiero')" class="bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-6 rounded-lg transition flex items-center gap-2">
                                        <span>←</span> Anterior
                                    </button>
                                @endif

                                @if($tipoIndex < $tiposPreguntas->count() - 1)
                                    <button type="button" onclick="switchTab('tipo-{{ $tipoIndex + 1 }}')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-6 rounded-lg transition flex items-center gap-2">
                                        Siguiente <span>→</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- BOTONES FINALES STICKY -->
                <div style="position: fixed; bottom: 0; left: 0; right: 0; width: 100%; background: #ffffff; border-top: 1px solid #e5e7eb; box-shadow: 0 -2px 10px rgba(0,0,0,0.08); z-index: 99999; padding: 12px 20px;">
                    <div style="max-width: 1600px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
                        <div style="font-size: 13px; color: #6b7280;">
                            <span style="font-weight: 600; color: #4f46e5;">📋 Nota:</span> Se guardarán todos los datos editados, nuevos registros y respuestas del semáforo.
                            <span id="autosave-indicator" style="margin-left: 12px; font-size: 12px; color: #9ca3af;">⚪ Sin auto-guardar</span>
                        </div>
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <a id="btnCancelar" href="{{ route('citas.show', $cita->id) }}" style="background: #6b7280; color: white; font-weight: 600; padding: 8px 20px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-size: 13px;">
                                <span>✖</span>
                                <span>Cancelar</span>
                            </a>
                            <button id="btnGuardar" type="submit" style="background: #4f46e5; color: white; font-weight: 700; padding: 10px 28px; border-radius: 6px; box-shadow: 0 2px 8px rgba(79, 70, 229, 0.3); display: inline-flex; align-items: center; gap: 8px; font-size: 14px; border: none; cursor: pointer;">
                                <span style="font-size: 16px;">💾</span>
                                <span>Guardar Entrevista</span>
                            </button>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <!-- TEMPLATES OCULTOS PARA JS -->
    <template id="template-deuda-entrevista">
        <div class="bg-yellow-50 p-3 rounded border border-yellow-300 relative">
            <p class="text-xs font-bold text-yellow-800 mb-2">Nueva Deuda Admitida:</p>
            <input type="hidden" name="deudas_entrevista[__INDEX__][admitida_en_entrevista]" value="1">
            <select name="deudas_entrevista[__INDEX__][tipo_deuda]" class="w-full mb-2 border rounded p-1 text-sm">
                <option value="Prestamo Particular">Préstamo Particular</option>
                <option value="Tarjeta Credito">Tarjeta Crédito</option>
                <option value="Prestamo Bancario">Préstamo Bancario</option>
                <option value="Otro">Otro</option>
            </select>
            <input type="number" name="deudas_entrevista[__INDEX__][monto_total]" placeholder="Monto Total (Q)" class="w-full mb-2 border rounded p-1 text-sm">
            <input type="number" name="deudas_entrevista[__INDEX__][cuota_mensual]" placeholder="Cuota Mensual (Q)" class="w-full mb-2 border rounded p-1 text-sm">
            <textarea name="deudas_entrevista[__INDEX__][nota_poligrafista]" placeholder="Nota del poli sobre esta admisión..." class="w-full border rounded p-1 text-sm"></textarea>
            <button type="button" onclick="this.parentElement.remove(); actualizarContadores();" class="text-red-500 text-xs mt-1 underline">Eliminar</button>
        </div>
    </template>

    <template id="template-academico">
        <div class="bg-indigo-50 p-3 rounded border border-indigo-100 relative">
            <button type="button" onclick="this.parentElement.remove(); actualizarContadores();" class="absolute top-1 right-1 text-red-500 hover:text-red-700 text-xs font-bold leading-none">×</button>
            <textarea name="academicos[__INDEX__][nivel]" rows="2" class="w-full font-bold text-indigo-900 bg-white border border-indigo-200 rounded focus:border-indigo-500 focus:ring-indigo-500 pr-6" placeholder="Nivel académico..."></textarea>
            <textarea name="academicos[__INDEX__][institucion]" rows="2" class="w-full text-sm text-indigo-700 mt-1 bg-white border border-indigo-200 rounded focus:border-indigo-500 focus:ring-indigo-500" placeholder="Institución..."></textarea>
            <textarea name="academicos[__INDEX__][detalle]" rows="2" class="w-full text-xs text-indigo-600 mt-1 bg-white border border-indigo-200 rounded focus:border-indigo-500 focus:ring-indigo-500" placeholder="Carrera, año inicio-fin, estado..."></textarea>
        </div>
    </template>

    <template id="template-experiencia">
        <div class="bg-green-50 p-3 rounded border border-green-100 relative">
            <button type="button" onclick="this.parentElement.remove(); actualizarContadores();" class="absolute top-1 right-1 text-red-500 hover:text-red-700 text-xs font-bold leading-none">×</button>
            <div class="flex justify-between items-start mb-2 pr-6">
                <div class="flex-1 mr-2">
                    <textarea name="experiencias[__INDEX__][empresa]" rows="2" class="w-full font-bold text-green-900 bg-white border border-green-200 rounded focus:border-green-500 focus:ring-green-500" placeholder="Nombre de la empresa..."></textarea>
                    <textarea name="experiencias[__INDEX__][puesto]" rows="2" class="w-full text-sm text-green-700 mt-1 bg-white border border-green-200 rounded focus:border-green-500 focus:ring-green-500" placeholder="Puesto desempeñado..."></textarea>
                </div>
                <div class="text-right text-xs text-green-600">
                    <textarea name="experiencias[__INDEX__][fecha_inicio]" rows="2" class="w-full text-xs text-green-600 bg-white border border-green-200 rounded focus:border-green-500 focus:ring-green-500 text-right" placeholder="Fecha inicio..."></textarea>
                    <textarea name="experiencias[__INDEX__][fecha_fin]" rows="2" class="w-full text-xs text-green-600 mt-1 bg-white border border-green-200 rounded focus:border-green-500 focus:ring-green-500 text-right" placeholder="Fecha fin..."></textarea>
                </div>
            </div>
            <textarea name="experiencias[__INDEX__][detalle]" rows="2" class="w-full text-xs text-green-700 bg-white border border-green-200 rounded focus:border-green-500 focus:ring-green-500" placeholder="Jefe inmediato, salario, motivo de retiro..."></textarea>
        </div>
    </template>

    <template id="template-familiar">
        <div class="bg-purple-50 p-3 rounded border border-purple-100 relative">
            <button type="button" onclick="this.parentElement.remove(); actualizarContadores();" class="absolute top-1 right-1 text-red-500 hover:text-red-700 text-xs font-bold leading-none">×</button>
            <textarea name="familiares[__INDEX__][nombre]" rows="2" class="w-full font-bold text-purple-900 bg-white border border-purple-200 rounded focus:border-purple-500 focus:ring-purple-500 pr-6" placeholder="Nombre completo del familiar..."></textarea>
            <textarea name="familiares[__INDEX__][parentesco]" rows="2" class="w-full text-sm text-purple-700 mt-1 bg-white border border-purple-200 rounded focus:border-purple-500 focus:ring-purple-500" placeholder="Parentesco..."></textarea>
            <textarea name="familiares[__INDEX__][detalle]" rows="3" class="w-full text-xs text-purple-700 mt-2 bg-white border border-purple-200 rounded focus:border-purple-500 focus:ring-purple-500" placeholder="Edad, ocupación, si vive con él, empresa donde trabaja..."></textarea>
        </div>
    </template>

    <!-- SCRIPTS DE FUNCIONALIDAD -->
    <script>
        // ==========================================
        // VARIABLES GLOBALES
        // ==========================================
        let deudaCount = 0;
        let acadCount = {{ count($academicos) }};
        let expCount = {{ count($experiencias) }};
        let famCount = {{ count($familiaresData) }};
        let currentTab = 'config';
        let hasChanges = false;
        let autosaveTimer = null;
        let lastAutosaveTime = null;

        // ==========================================
        // NAVEGACIÓN DE FICHAS (TABS)
        // ==========================================
        function switchTab(tabId) {
            // Ocultar todas las fichas
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            // Mostrar la ficha seleccionada
            const target = document.getElementById('tab-' + tabId);
            if (target) target.classList.remove('hidden');

            // Actualizar botones de tabs
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('bg-indigo-100', 'text-indigo-700', 'border-indigo-500');
                btn.classList.add('text-gray-600', 'border-transparent');
            });
            const activeBtn = document.querySelector(`[data-tab="${tabId}"]`);
            if (activeBtn) {
                activeBtn.classList.add('bg-indigo-100', 'text-indigo-700', 'border-indigo-500');
                activeBtn.classList.remove('text-gray-600', 'border-transparent');
            }

            currentTab = tabId;

            // Auto-save al cambiar de ficha si hay cambios
            if (hasChanges) {
                triggerAutosave();
            }

            // Scroll al inicio
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // ==========================================
        // AUTO-GUARDADO
        // ==========================================
        function startAutosaveTimer() {
            // Limpiar timer anterior
            if (autosaveTimer) clearInterval(autosaveTimer);

            // Timer cada 60 segundos
            autosaveTimer = setInterval(() => {
                if (hasChanges) {
                    triggerAutosave();
                }
            }, 60000);
        }

        function triggerAutosave() {
            const indicator = document.getElementById('autosave-indicator');
            indicator.textContent = '🟡 Guardando...';
            indicator.style.color = '#f59e0b';

            const form = document.getElementById('entrevistaForm');
            const formData = new FormData(form);
            
            // IMPORTANTE: Eliminar _method para que Laravel no confunda POST con PUT
            formData.delete('_method');

            fetch('{{ route('entrevistas.autosave', $cita->id) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    hasChanges = false;
                    lastAutosaveTime = new Date();
                    updateAutosaveIndicator();
                } else {
                    throw new Error(data.message || 'Error desconocido');
                }
            })
            .catch(err => {
                console.error('Autosave error:', err);
                indicator.textContent = '🔴 Error al guardar';
                indicator.style.color = '#ef4444';
                // Reintentar en 30 segundos
                setTimeout(() => {
                    if (hasChanges) triggerAutosave();
                }, 30000);
            });
        }

        function updateAutosaveIndicator() {
            const indicator = document.getElementById('autosave-indicator');
            if (!lastAutosaveTime) {
                indicator.textContent = '⚪ Sin auto-guardar';
                indicator.style.color = '#9ca3af';
                return;
            }

            const seconds = Math.floor((new Date() - lastAutosaveTime) / 1000);
            if (seconds < 60) {
                indicator.textContent = `🟢 Guardado hace ${seconds}s`;
                indicator.style.color = '#22c55e';
            } else {
                const minutes = Math.floor(seconds / 60);
                indicator.textContent = `🟢 Guardado hace ${minutes}min`;
                indicator.style.color = '#22c55e';
            }
        }

        // Actualizar indicador cada 10 segundos
        setInterval(updateAutosaveIndicator, 10000);

        // Detectar cambios en el formulario
        document.addEventListener('input', () => { hasChanges = true; });
        document.addEventListener('change', () => { hasChanges = true; });

        // ==========================================
        // PREPARAR ENVÍO DEL FORMULARIO
        // ==========================================
        function prepararEnvio() {
            // Mostrar TODAS las fichas para que el navegador envíe todos los campos
            document.querySelectorAll('.tab-content').forEach(el => {
                el.classList.remove('hidden');
                el.style.display = 'block';
            });
            return true; // Permitir el envío
        }

        // ==========================================
        // FUNCIONES EXISTENTES
        // ==========================================
        function toggleEditPregunta(id) {
            const container = document.getElementById(`edit-container-${id}`);
            if (container.classList.contains('hidden')) {
                container.classList.remove('hidden');
                container.querySelector('input').focus();
            } else {
                container.classList.add('hidden');
            }
        }

        function setRiesgo(id, nivel) {
            document.getElementById(`input-riesgo-${id}`).value = nivel;
            const card = document.getElementById(`card-pregunta-${id}`);
            card.classList.remove('bg-red-50', 'border-red-300', 'ring-1', 'ring-red-300', 'bg-yellow-50', 'border-yellow-300', 'ring-1', 'ring-yellow-300', 'bg-white', 'border-gray-200');

            if(nivel === 'critico') {
                card.classList.add('bg-red-50', 'border-red-300', 'ring-1', 'ring-red-300');
                document.getElementById(`nota-container-${id}`).classList.remove('hidden');
            } else if (nivel === 'atencion') {
                card.classList.add('bg-yellow-50', 'border-yellow-300', 'ring-1', 'ring-yellow-300');
                document.getElementById(`nota-container-${id}`).classList.remove('hidden');
            } else {
                card.classList.add('bg-white', 'border-gray-200');
                document.getElementById(`nota-container-${id}`).classList.add('hidden');
            }
        }

        function actualizarContadores() {
            const acadContainer = document.getElementById('academicos-container');
            const expContainer = document.getElementById('experiencias-container');
            const famContainer = document.getElementById('familiares-container');

            if (document.getElementById('academicos-count')) {
                document.getElementById('academicos-count').textContent = acadContainer ? acadContainer.children.length : 0;
            }
            if (document.getElementById('experiencias-count')) {
                document.getElementById('experiencias-count').textContent = expContainer ? expContainer.children.length : 0;
            }
            if (document.getElementById('familiares-count')) {
                document.getElementById('familiares-count').textContent = famContainer ? famContainer.children.length : 0;
            }
        }

        function agregarDeudaEntrevista() {
            const template = document.getElementById('template-deuda-entrevista');
            const container = document.getElementById('deudas-entrevista-container');
            const clone = template.content.cloneNode(true);
            clone.querySelectorAll('input, select, textarea').forEach(el => {
                if(el.name) el.name = el.name.replace('__INDEX__', deudaCount);
            });
            container.appendChild(clone);
            deudaCount++;
            hasChanges = true;
        }

        function agregarAcademico() {
            const template = document.getElementById('template-academico');
            const container = document.getElementById('academicos-container');
            const clone = template.content.cloneNode(true);
            clone.querySelectorAll('textarea').forEach(el => {
                if(el.name) el.name = el.name.replace('__INDEX__', acadCount);
            });
            container.appendChild(clone);
            acadCount++;
            actualizarContadores();
            hasChanges = true;
        }

        function agregarExperiencia() {
            const template = document.getElementById('template-experiencia');
            const container = document.getElementById('experiencias-container');
            const clone = template.content.cloneNode(true);
            clone.querySelectorAll('textarea').forEach(el => {
                if(el.name) el.name = el.name.replace('__INDEX__', expCount);
            });
            container.appendChild(clone);
            expCount++;
            actualizarContadores();
            hasChanges = true;
        }

        function agregarFamiliar() {
            const template = document.getElementById('template-familiar');
            const container = document.getElementById('familiares-container');
            const clone = template.content.cloneNode(true);
            clone.querySelectorAll('textarea').forEach(el => {
                if(el.name) el.name = el.name.replace('__INDEX__', famCount);
            });
            container.appendChild(clone);
            famCount++;
            actualizarContadores();
            hasChanges = true;
        }

        // ==========================================
        // INICIALIZACIÓN
        // ==========================================
        document.addEventListener('DOMContentLoaded', function() {
            startAutosaveTimer();
            updateAutosaveIndicator();
        });
    </script>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #c7c7c7; border-radius: 3px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #a0a0a0; }

        /* Ocultar scrollbar en tabs pero mantener funcionalidad */
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }

        /* Botón guardar - hover effect */
        #btnGuardar:hover {
            background: #4338ca !important;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4) !important;
        }
        #btnCancelar:hover {
            background: #4b5563 !important;
        }
    </style>
</x-app-layout>
