<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Pregunta: ') . $item->campo_json_key }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.plantillas.update', $item->id) }}">
                @csrf
                @method('PUT')
                <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-6">
                    
                    <!-- Identificación -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-b pb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Clave JSON (ID Único)</label>
                            <input type="text" value="{{ $item->campo_json_key }}" disabled 
                                class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 text-gray-500 shadow-sm cursor-not-allowed">
                            <p class="text-xs text-gray-500 mt-1">No editable para mantener integridad de datos.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tipo / Categoría</label>
                            <input type="text" name="plantilla_tipo" list="tipos-sugeridos-edit" value="{{ $item->plantilla_tipo }}" required 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 uppercase">
                            <datalist id="tipos-sugeridos-edit">
                                <option value="MEDICA"><option value="VICIOS"><option value="DROGAS">
                                <option value="ANTECEDENTES"><option value="LABORAL"><option value="OTROS"><option value="RELEVANTES">
                            </datalist>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Orden de Impresión</label>
                            <input type="number" name="orden_impresion" value="{{ $item->orden_impresion }}" required 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>

                    <!-- Textos Visuales -->
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-bold text-indigo-700 mb-2">📝 Vista del Usuario (Formulario)</h3>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Pregunta Neutral</label>
                            <input type="text" name="titulo_pregunta" value="{{ $item->titulo_pregunta }}" required 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>

                    <!-- Textos Informe -->
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-bold text-green-700 mb-2">📄 Vista del Informe (PDF)</h3>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Encabezado del Tema</label>
                            <input type="text" name="titulo_informe" value="{{ $item->titulo_informe }}" required 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Texto si responde SÍ</label>
                                <textarea name="texto_si" rows="4" required 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ $item->texto_si }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Texto si responde NO</label>
                                <textarea name="texto_no" rows="4" required 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ $item->texto_no }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Opciones -->
                    <div class="flex items-center gap-6">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="es_riesgo_critico" value="1" {{ $item->es_riesgo_critico ? 'checked' : '' }} class="rounded text-red-600 focus:ring-red-500">
                            <span class="ml-2 text-sm font-medium text-gray-900">Es Riesgo Crítico</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="activo" value="1" {{ $item->activo ? 'checked' : '' }} class="rounded text-green-600 focus:ring-green-500">
                            <span class="ml-2 text-sm font-medium text-gray-900">Activo</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="visible_pre_entrevista" value="1" {{ $item->visible_pre_entrevista ? 'checked' : '' }} class="rounded text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm font-medium text-gray-900" title="Si no está marcado, la pregunta solo se verá en la entrevista presencial">👁️ Visible en Pre-Entrevista</span>
                        </label>
                    </div>

                    <!-- Información de Visibilidad -->
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-blue-700">
                                    <strong>Visibilidad en Pre-Entrevista:</strong>
                                    @if($item->visible_pre_entrevista)
                                        <span class="text-green-600 font-bold">✅ Esta pregunta SÍ se muestra en la pre-entrevista web.</span>
                                    @else
                                        <span class="text-orange-600 font-bold">🔒 Esta pregunta NO se muestra en la pre-entrevista web (solo entrevista presencial).</span>
                                    @endif
                                </p>
                                <p class="text-xs text-blue-600 mt-1">
                                    Las preguntas de tipo RELEVANTES, VALIDACION_DIA, ESTADO_ACTUAL y SOLO_ENTREVISTA deberían estar marcadas como "No visibles".
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-4">
                    <a href="{{ route('admin.plantillas.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded">Cancelar</a>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded shadow-lg">💾 Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>