<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Banco de Preguntas (Plantillas Narrativas)') }}
            </h2>
            <a href="{{ route('admin.plantillas.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-black font-bold py-2 px-4 rounded shadow transition flex items-center gap-2">
                <span>➕</span> Nueva Pregunta
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Filtros -->
            <div class="bg-white p-4 rounded-lg shadow-sm mb-6 flex flex-col md:flex-row gap-4 items-end">
                <form method="GET" action="{{ route('admin.plantillas.index') }}" class="flex flex-col md:flex-row gap-4 w-full">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700">Buscar</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Por pregunta o clave..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="w-full md:w-48">
                        <label class="block text-sm font-medium text-gray-700">Tipo</label>
                        <select name="tipo" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Todos</option>
                            @foreach($tipos as $t)
                                <option value="{{ $t }}" {{ request('tipo') == $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="bg-indigo-600 text-black px-6 py-2 rounded-md hover:bg-indigo-700 font-bold">Filtrar</button>
                    <a href="{{ route('admin.plantillas.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-300 font-bold text-center">Limpiar</a>
                </form>
            </div>

            <!-- Tabla de Resultados -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Orden</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pregunta (Usuario)</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Encabezado (Informe)</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">👁️ Pre-Entrevista</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Riesgo</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($preguntas as $p)
                        <tr class="{{ $p->activo ? '' : 'bg-gray-50 opacity-60' }}">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $p->orden_impresion }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-indigo-600">{{ $p->plantilla_tipo }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900 max-w-xs truncate" title="{{ $p->titulo_pregunta }}">{{ $p->titulo_pregunta }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700 font-semibold">{{ $p->titulo_informe }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($p->visible_pre_entrevista)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        ✅ Visible
                                    </span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800" title="Solo entrevista presencial">
                                        🔒 Solo Presencial
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($p->es_riesgo_critico)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">CRÍTICO</span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($p->activo)
                                    <span class="text-green-600 font-bold">● Activo</span>
                                @else
                                    <span class="text-gray-500">○ Inactivo</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <a href="{{ route('admin.plantillas.edit', $p->id) }}" class="text-indigo-600 hover:text-indigo-900 font-bold">✏️ Editar</a>

                                <form action="{{ route('admin.plantillas.toggle', $p->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-gray-600 hover:text-gray-900 underline text-xs">
                                        {{ $p->activo ? 'Desactivar' : 'Activar' }}
                                    </button>
                                </form>

                                <form action="{{ route('admin.plantillas.destroy', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Estás seguro? Esto eliminará la pregunta permanentemente.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-bold">🗑️</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500 italic">No se encontraron preguntas con esos filtros.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                
                <div class="p-4">
                    {{ $preguntas->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>