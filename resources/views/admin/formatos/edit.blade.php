<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Configurar Formato: ') . $formato->nombre_plantilla }}
            </h2>
            <a href="{{ route('admin.formatos.index') }}" class="text-sm text-gray-600 hover:text-gray-900">← Volver al Listado</a>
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

            <!-- FORMULARIO PRINCIPAL -->
            <form method="POST" action="{{ route('admin.formatos.update', $formato->id) }}" id="forma-configuracion">
                @csrf
                @method('PUT')

                <!-- Configuración Básica del Formato -->
                <div class="bg-white p-6 rounded-lg shadow-sm mb-6 border-b-4 border-indigo-500">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Datos Generales del Formato</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Nombre del Formato</label>
                            <input type="text" name="nombre_plantilla" value="{{ old('nombre_plantilla', $formato->nombre_plantilla) }}" required 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Clave Interna (Ej: PRE_EMPLEO)</label>
                            <input type="text" name="clave_formato" value="{{ old('clave_formato', $formato->clave_formato) }}" required uppercase
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <p class="text-xs text-gray-500 mt-1">Usa mayúsculas y guiones bajos. Sin espacios.</p>
                        </div>
                        <div class="flex items-center mt-6">
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="activo" value="1" {{ old('activo', $formato->activo) ? 'checked' : '' }} class="rounded text-green-600 focus:ring-green-500">
                                <span class="ml-2 text-sm font-medium text-gray-900">Formato Activo</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    
                    <!-- COLUMNA IZQUIERDA (2/3): BANCO DE PREGUNTAS DISPONIBLES -->
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-indigo-50 p-4 rounded-lg border border-indigo-200">
                            <h3 class="text-md font-bold text-indigo-800">📚 Banco de Preguntas Disponibles</h3>
                            <p class="text-sm text-indigo-700">Marca las casillas de las preguntas que deseas incluir en este formato. Están agrupadas por tipo.</p>
                        </div>

                        @foreach($todasLasPlantillas as $tipo => $plantillas)
                        <div class="bg-white rounded-lg shadow-sm overflow-hidden border border-gray-200">
                            <div class="bg-gray-50 px-4 py-2 border-b border-gray-200 font-bold text-gray-700 flex justify-between">
                                <span>{{ $tipo }}</span>
                                <span class="text-xs bg-gray-200 px-2 py-1 rounded-full">{{ $plantillas->count() }} preguntas</span>
                            </div>
                            <div class="p-4 grid grid-cols-1 gap-2 max-h-96 overflow-y-auto custom-scrollbar">
                                @foreach($plantillas as $p)
                                    <label class="flex items-start space-x-3 p-3 hover:bg-blue-50 rounded cursor-pointer transition border {{ in_array($p->id, $seleccionados) ? 'border-green-500 bg-green-50 ring-1 ring-green-500' : 'border-transparent hover:border-blue-200' }}">
                                        <input type="checkbox" name="plantillas[]" value="{{ $p->id }}" 
                                            {{ in_array($p->id, $seleccionados) ? 'checked' : '' }}
                                            class="mt-1 h-5 w-5 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded checkbox-plantilla">
                                        <div class="flex-1">
                                            <span class="block text-sm font-bold text-gray-900">{{ $p->titulo_pregunta }}</span>
                                            <span class="block text-xs text-gray-500 italic">Informe: "{{ $p->titulo_informe }}"</span>
                                            @if($p->es_riesgo_critico)
                                                <span class="inline-block mt-1 px-2 py-0.5 rounded text-xs font-bold bg-red-100 text-red-800">⚠️ Riesgo Crítico</span>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- COLUMNA DERECHA (1/3): RESUMEN Y ACCIONES -->
                    <div class="lg:col-span-1">
                        <div class="bg-white p-6 rounded-lg shadow-lg sticky top-6 border-t-4 border-green-500">
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Resumen de Selección</h3>
                            <p class="text-sm text-gray-600 mb-4">
                                Selecciona las preguntas. El contador muestra cuántas se guardarán.
                            </p>
                            
                            <!-- Contador con Diagnóstico -->
                            <div class="mb-6 bg-gray-50 p-4 rounded-lg text-center border border-gray-200">
                                <span class="block text-xs font-bold text-gray-500 uppercase">Total Preguntas a Guardar</span>
                                <div id="contador-seleccion" class="text-4xl font-extrabold text-indigo-600">{{ count($seleccionados) }}</div>
                                <p id="mensaje-aviso" class="text-xs text-red-500 font-bold mt-2 hidden">⚠️ Debes seleccionar al menos una pregunta.</p>
                            </div>

                            <!-- Botón de Envío -->
                            <button type="submit" id="btn-guardar" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-4 rounded-lg shadow-lg transition transform hover:scale-105 flex items-center justify-center gap-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                                💾 Guardar Configuración
                            </button>
                            
                            <a href="{{ route('admin.formatos.index') }}" class="block text-center mt-4 text-sm text-gray-500 hover:text-gray-800 underline">
                                Cancelar y Volver
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Script SOLO para interfaz visual (Sin interceptar el envío) -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('.checkbox-plantilla');
            const contador = document.getElementById('contador-seleccion');
            const btnGuardar = document.getElementById('btn-guardar');
            const mensajeAviso = document.getElementById('mensaje-aviso');

            function actualizarEstado() {
                let count = 0;
                
                checkboxes.forEach(cb => {
                    const label = cb.closest('label');
                    if (cb.checked) {
                        count++;
                        // Estilo seleccionado
                        label.classList.add('border-green-500', 'bg-green-50', 'ring-1', 'ring-green-500');
                        label.classList.remove('border-transparent', 'hover:border-blue-200');
                    } else {
                        // Estilo normal
                        label.classList.remove('border-green-500', 'bg-green-50', 'ring-1', 'ring-green-500');
                        label.classList.add('border-transparent', 'hover:border-blue-200');
                    }
                });

                // Actualizar número
                contador.innerText = count;

                // Validación visual y de botón
                if (count === 0) {
                    if(mensajeAviso) mensajeAviso.classList.remove('hidden');
                    if(btnGuardar) {
                        btnGuardar.disabled = true;
                        btnGuardar.classList.add('opacity-50', 'cursor-not-allowed', 'bg-gray-400');
                        btnGuardar.classList.remove('bg-green-600', 'hover:bg-green-700', 'hover:scale-105');
                    }
                } else {
                    if(mensajeAviso) mensajeAviso.classList.add('hidden');
                    if(btnGuardar) {
                        btnGuardar.disabled = false;
                        btnGuardar.classList.remove('opacity-50', 'cursor-not-allowed', 'bg-gray-400');
                        btnGuardar.classList.add('bg-green-600', 'hover:bg-green-700', 'hover:scale-105');
                    }
                }
            }

            // Escuchar cambios
            checkboxes.forEach(cb => {
                cb.addEventListener('change', actualizarEstado);
            });

            // Ejecutar al cargar para validar estado inicial
            actualizarEstado();
            
            // NOTA IMPORTANTE: Ya NO hay interceptor de submit. 
            // El formulario se envía nativamente al servidor.
        });
    </script>
    
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #c7c7c7; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #a0a0a0; }
    </style>
</x-app-layout>