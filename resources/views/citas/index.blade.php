<x-app-layout>
    <x-slot name="header">
    <div class="flex justify-between items-center mb-6">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Citas') }}
        </h2>
        
        @if(in_array(strtoupper(Auth::user()->rol), ['ADMIN', 'AGENDADOR']))
            <!-- Estilo Inline Directo para garantizar visibilidad -->
            <a href="{{ route('citas.create') }}" 
               style="background-color: #D3D3D3; color: black; font-weight: bold; padding: 10px 20px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <span style="font-size: 1.2em;">➕</span>
                <span>Nueva Cita</span>
            </a>
        @endif
    </div>
</x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Mensajes de éxito -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <!-- Filtros simples (Opcional) -->
                    <form method="GET" action="{{ route('citas.index') }}" class="mb-4 flex gap-2">
                        <input type="date" name="fecha" value="{{ request('fecha') }}" class="border-gray-300 rounded-md shadow-sm">
                        <button type="submit" class="bg-gray-200 hover:bg-gray-300 px-3 py-1 rounded">Filtrar</button>
                        <a href="{{ route('citas.index') }}" class="bg-gray-200 hover:bg-gray-300 px-3 py-1 rounded">Limpiar</a>
                    </form>

                    <!-- Tabla de Citas -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha/Hora</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Candidato</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Empresa</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asignado a</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($citas as $cita)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ \Carbon\Carbon::parse($cita->fecha_hora_programada)->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $cita->evaluado_nombre }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $cita->empresa }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $cita->tipoProceso->nombre ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $cita->usuarioAsignado->nombre ?? 'Sin asignar' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                @if($cita->estado_actual == 'COMPLETADO') bg-green-100 text-green-800
                                                @elseif($cita->estado_actual == 'CANCELADO') bg-red-100 text-red-800
                                                @else bg-yellow-100 text-yellow-800
                                                @endif">
                                                {{ $cita->estado_actual }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('citas.show', $cita->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-2">Ver</a>
                                            
                                            {{-- Editar: Visible para ADMIN y AGENDADOR --}}
                                            @if(in_array(strtoupper(Auth::user()->rol), ['ADMIN', 'AGENDADOR']))
                                            <a href="{{ route('citas.edit', $cita->id) }}" class="text-blue-600 hover:text-blue-900 mr-2">Editar</a>
                                            @endif

                                                {{-- Eliminar: Solo visible para ADMIN (Opcional, si decides agregarlo después) --}}
                                            @if(Auth::user()->rol === 'ADMIN')
                                            <form action="{{ route('citas.destroy', $cita->id) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta cita? Esta acción no se puede deshacer.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-bold bg-red-50 px-2 py-1 rounded hover:bg-red-100 transition">
                                            🗑️ Eliminar
                                            </button>
                                            </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                            No hay citas registradas para mostrar.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    <div class="mt-4">
                        {{ $citas->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>