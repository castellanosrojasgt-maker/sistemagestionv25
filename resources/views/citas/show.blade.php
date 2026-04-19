<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detalle de Cita #') . $cita->id }}
            </h2>
            
            <!-- Botón Volver -->
            <a href="{{ route('citas.index') }}" 
               style="background-color: #D3D3D3; color: black; font-weight: bold; padding: 8px 16px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; font-size: 0.9em;">
                ← Volver al Listado
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Mensajes de Estado -->
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- FILA SUPERIOR: Información Principal -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                
                <!-- Tarjeta 1: Datos del Candidato -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-blue-500">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2">👤 Candidato</h3>
                        <p class="font-semibold text-xl">{{ $cita->evaluado_nombre }}</p>
                        <p class="text-gray-600 mt-1"><strong>DPI:</strong> {{ $cita->evaluado_dni }}</p>
                        <p class="text-gray-600 mt-1"><strong>Puesto:</strong> {{ $cita->perfil_puesto ?? 'N/A' }}</p>
                        <p class="text-gray-600 mt-1"><strong>Empresa:</strong> {{ $cita->empresa }}</p>
                    </div>
                </div>

                                <!-- Tarjeta 2: Configuración de la Cita y Modalidad -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-indigo-500">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2">📅 Detalles de la Cita</h3>
                        
                        <p class="text-gray-800"><strong>Fecha:</strong> {{ $cita->fecha_hora_programada->format('d/m/Y H:i') }}</p>
                        <p class="text-gray-800 mt-2"><strong>Proceso:</strong> {{ $cita->tipoProceso->nombre ?? 'N/A' }}</p>
                        <p class="text-gray-800"><strong>Prueba:</strong> {{ $cita->tipoPrueba->nombre ?? 'N/A' }}</p>
                        
                        <!-- Modalidad de Evaluación -->
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <p class="text-gray-800"><strong>📍 Modalidad:</strong> 
                                <span class="px-2 py-1 rounded text-xs font-bold 
                                    @if($cita->tipoEvaluacion && str_contains(strtolower($cita->tipoEvaluacion->nombre), 'virtual')) bg-blue-100 text-blue-800
                                    @elseif($cita->tipoEvaluacion && str_contains(strtolower($cita->tipoEvaluacion->nombre), 'externo')) bg-orange-100 text-orange-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ $cita->tipoEvaluacion->nombre ?? 'No definida' }}
                                </span>
                            </p>

                            <!-- BOTÓN DE LINK DE REUNIÓN (Solo si es Virtual y hay link) -->
                            @if($cita->tipoEvaluacion && str_contains(strtolower($cita->tipoEvaluacion->nombre), 'virtual') && !empty($cita->link_reunion))
                                <div class="mt-3 bg-blue-50 p-3 rounded-md border border-blue-200">
                                    <p class="text-xs text-blue-600 font-semibold mb-2">🔗 Enlace de Supervisión:</p>
                                    <a href="{{ $cita->link_reunion }}" target="_blank" 
                                       class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-150 ease-in-out flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                        Unirse a la Reunión (Supervisión)
                                    </a>
                                    <p class="text-xs text-gray-500 mt-2 text-center truncate">{{ $cita->link_reunion }}</p>
                                </div>
                            @endif

                            <!-- Aviso para Externos -->
                            @if($cita->tipoEvaluacion && str_contains(strtolower($cita->tipoEvaluacion->nombre), 'externo'))
                                <div class="mt-3 bg-orange-50 p-3 rounded-md border border-orange-200">
                                    <p class="text-xs text-orange-800 font-semibold">⚠️ Evaluación en sitio externo.</p>
                                    @if(!empty($cita->observaciones))
                                        <p class="text-xs text-gray-600 mt-1">Nota: {{ Str::limit($cita->observaciones, 50) }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <p class="text-gray-800 mt-4"><strong>Asignado a:</strong> 
                            <span class="{{ $cita->usuarioAsignado ? 'text-green-600 font-bold' : 'text-red-500' }}">
                                {{ $cita->usuarioAsignado->nombre ?? 'Sin Asignar' }}
                            </span>
                        </p>
                    </div>
                </div>

                <!-- Tarjeta 3: Estado Actual y Acciones -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-orange-500">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2">⚡ Estado & Acciones</h3>
                        
                        <div class="mb-4 text-center">
                            <span class="inline-block px-4 py-2 rounded-full text-sm font-bold 
                                @if($cita->estado_actual == 'COMPLETADO') bg-green-100 text-green-800
                                @elseif($cita->estado_actual == 'CANCELADO') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                {{ $cita->estado_actual }}
                            </span>
                        </div>

                        <!-- Botones de Acción Rápida -->
                        <div class="space-y-2">
                            @if($cita->estado_actual == 'PROGRAMADO' || $cita->estado_actual == 'PENDIENTE_LLEGADA')
                                <button class="w-full bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded transition">
                                    📥 Marcar Llegada
                                </button>
                            @endif

                            @if($cita->estado_actual == 'EN_ENTREVISTA' || $cita->estado_actual == 'PENDIENTE_LLEGADA')
                                <a href="#" class="block w-full bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded text-center transition">
                                    📝 Iniciar Entrevista
                                </a>
                            @endif

                            @if(Auth::user()->rol === 'ADMIN')
                                <a href="{{ route('citas.edit', $cita->id) }}" class="block w-full bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded text-center transition mt-2">
                                    ✏️ Editar Cita
                                </a>
                            @endif
                            {{-- Botón para iniciar la entrevista --}}
                            @if(in_array(Auth::user()->rol, ['ADMIN', 'POLIGRAFISTA']))
                            <a href="{{ route('entrevistas.editar', $cita->id) }}" 
                            class="bg-indigo-600 hover:bg-indigo-700 text-black font-bold py-2 px-4 rounded inline-flex items-center gap-2 shadow-md transition transform hover:scale-105">
                                <span>📝</span>
                                <span>Realizar Entrevista</span>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- FILA INFERIOR: Historial de Estados -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2">🕒 Historial de Movimientos</h3>
                    
                    @if($cita->historialEstados->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha/Hora</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado Anterior</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nuevo Estado</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usuario</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($cita->historialEstados->sortByDesc('fecha_hora') as $historial)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $historial->fecha_hora->format('d/m/Y H:i:s') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $historial->estado_anterior ?? '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                                {{ $historial->estado_nuevo }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $historial->usuario->nombre ?? 'Sistema' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500 italic">Aún no hay movimientos registrados para esta cita.</p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>