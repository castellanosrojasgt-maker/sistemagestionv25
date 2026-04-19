<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nueva Cita') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <!-- Mostrar Errores de Validación -->
                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
                            <strong class="font-bold">¡Atención!</strong>
                            <ul class="mt-2 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Mostrar Advertencia de Carga -->
                    @if (session('warning_carga'))
                        <div class="bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 rounded relative mb-6">
                            {{ session('warning_carga') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('citas.store') }}">
                        @csrf

                        <!-- Datos del Candidato -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="evaluado_nombre" class="block font-medium text-sm text-gray-700">Nombre Completo</label>
                                <input type="text" name="evaluado_nombre" id="evaluado_nombre" required 
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1"
                                    value="{{ old('evaluado_nombre') }}">
                                @error('evaluado_nombre') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="evaluado_dni" class="block font-medium text-sm text-gray-700">DPI / Identificación</label>
                                <input type="text" name="evaluado_dni" id="evaluado_dni" required 
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1"
                                    value="{{ old('evaluado_dni') }}">
                                @error('evaluado_dni') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Datos de la Empresa -->
                        <div class="mb-6">
                            <label for="empresa" class="block font-medium text-sm text-gray-700">Empresa</label>
                            <input type="text" name="empresa" id="empresa" required 
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1"
                                value="{{ old('empresa') }}">
                                @error('empresa') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Configuración de la Cita -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="fecha_hora_programada" class="block font-medium text-sm text-gray-700">Fecha y Hora</label>
                                <input type="datetime-local" name="fecha_hora_programada" id="fecha_hora_programada" required 
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1"
                                    value="{{ old('fecha_hora_programada') }}">
                                @error('fecha_hora_programada') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="asignado_a" class="block font-medium text-sm text-gray-700">Asignar a Poligrafista</label>
                                <select name="asignado_a" id="asignado_a" 
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1">
                                    <option value="">-- Sin Asignar --</option>
                                    @foreach($poligrafistas as $poli)
                                        <option value="{{ $poli->id }}" {{ old('asignado_a') == $poli->id ? 'selected' : '' }}>
                                            {{ $poli->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Catálogos Principales -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="tipo_proceso_id" class="block font-medium text-sm text-gray-700">Tipo de Proceso</label>
                                <select name="tipo_proceso_id" id="tipo_proceso_id" required
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1">
                                    <option value="">-- Seleccione --</option>
                                    @foreach($tiposProceso as $tipo)
                                        <option value="{{ $tipo->id }}" {{ old('tipo_proceso_id') == $tipo->id ? 'selected' : '' }}>
                                            {{ $tipo->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="tipo_prueba_id" class="block font-medium text-sm text-gray-700">Tipo de Prueba</label>
                                <select name="tipo_prueba_id" id="tipo_prueba_id" required
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1">
                                    <option value="">-- Seleccione --</option>
                                    @foreach($tiposPrueba as $tipo)
                                        <option value="{{ $tipo->id }}" {{ old('tipo_prueba_id') == $tipo->id ? 'selected' : '' }}>
                                            {{ $tipo->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Selector de Formato de Informe -->
                        <div class="mb-6">
                            <label for="config_informe_id" class="block font-medium text-sm text-gray-700">
                                📄 Formato de Entrevista / Informe
                            </label>
                            <select name="config_informe_id" id="config_informe_id" required
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1">
                                <option value="">-- Seleccione el tipo de evaluación --</option>
                                @foreach($formatos as $formato)
                                    <option value="{{ $formato->id }}" {{ old('config_informe_id') == $formato->id ? 'selected' : '' }}>
                                        {{ $formato->nombre_plantilla }} ({{ $formato->clave_formato }})
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1">
                                Esto definirá qué preguntas se incluirán en la pre-entrevista y el informe final.
                            </p>
                            @error('config_informe_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- NUEVO: Tipo de Evaluación (Modalidad) -->
                        <div class="mb-6">
                            <label for="tipo_evaluacion_id" class="block font-medium text-sm text-gray-700">
                                📍 Modalidad de Evaluación
                            </label>
                            <select name="tipo_evaluacion_id" id="tipo_evaluacion_id" required 
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1"
                                onchange="toggleLinkReunion()">
                                <option value="">-- Seleccione Modalidad --</option>
                                @foreach($tiposEvaluacion as $tipo)
                                    <option value="{{ $tipo->id }}" {{ old('tipo_evaluacion_id') == $tipo->id ? 'selected' : '' }}>
                                        {{ $tipo->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Define si es Presencial, Virtual o Externo.</p>
                            @error('tipo_evaluacion_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- CAMPO CONDICIONAL: Link de Reunión -->
                        <div id="div_link_reunion" class="mb-6 hidden">
                            <label for="link_reunion" class="block font-medium text-sm text-gray-700">
                                🔗 Link de la Reunión (Zoom/Teams/Meet)
                            </label>
                            <input type="url" name="link_reunion" id="link_reunion" 
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1"
                                value="{{ old('link_reunion') }}"
                                placeholder="https://zoom.us/j/...">
                            <p class="text-xs text-gray-500 mt-1">Obligatorio si la evaluación es Virtual.</p>
                            @error('link_reunion') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Script para mostrar/ocultar el link -->
                        <script>
                            function toggleLinkReunion() {
                                const select = document.getElementById('tipo_evaluacion_id');
                                const divLink = document.getElementById('div_link_reunion');
                                const inputLink = document.getElementById('link_reunion');
                                
                                // Obtenemos el texto de la opción seleccionada
                                const selectedText = select.options[select.selectedIndex].text.toLowerCase();

                                // Si el nombre contiene "virtual", mostramos el campo
                                if (selectedText.includes('virtual')) {
                                    divLink.classList.remove('hidden');
                                    inputLink.required = true; 
                                } else {
                                    divLink.classList.add('hidden');
                                    inputLink.required = false;
                                    inputLink.value = ''; // Limpiar si cambia a no virtual
                                }
                            }

                            // Ejecutar al cargar por si hay un valor viejo (error de validación)
                            document.addEventListener('DOMContentLoaded', toggleLinkReunion);
                        </script>

                        <!-- Sección de Notas y Observaciones -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 border-t pt-6 mt-6">
                            
                            <!-- Notas de la Empresa -->
                            <div>
                                <label for="notas_empresa" class="block font-medium text-sm text-gray-700">
                                    🏢 Notas de la Empresa
                                    <span class="text-xs text-gray-500 block">(Formatos especiales, requerimientos, etc.)</span>
                                </label>
                                <textarea name="notas_empresa" id="notas_empresa" rows="3"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1"
                                    placeholder="Ej: Usan formato propio de consentimiento informado...">{{ old('notas_empresa') }}</textarea>
                            </div>

                            <!-- Observaciones Generales -->
                            <div>
                                <label for="observaciones" class="block font-medium text-sm text-gray-700">
                                    📝 Observaciones del Candidato
                                    <span class="text-xs text-gray-500 block">(Temas a profundizar, alertas, etc.)</span>
                                </label>
                                <textarea name="observaciones" id="observaciones" rows="3"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1"
                                    placeholder="Ej: Profundizar en salida del último empleo...">{{ old('observaciones') }}</textarea>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="flex items-center justify-end mt-6 pt-6 border-t border-gray-200">
                            <a href="{{ route('citas.index') }}" class="text-gray-700 bg-gray-200 hover:bg-gray-300 font-bold py-2 px-4 rounded mr-3 transition duration-150 ease-in-out">
                                Cancelar
                            </a>
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow-lg transition duration-150 ease-in-out">
                                💾 Guardar Cita
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>