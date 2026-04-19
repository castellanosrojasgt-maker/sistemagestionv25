<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Cita #') . $cita->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form method="POST" action="{{ route('citas.update', $cita->id) }}">
                        @csrf
                        @method('PUT') <!-- Importante para indicar que es una actualización -->
			@if ($errors->any())
                            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm" role="alert">
                                <p class="font-bold">¡Atención! No se pudo guardar la cita.</p>
                                <ul class="mt-2 list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <!-- Datos del Candidato -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block font-medium text-sm text-gray-700">Nombre Completo</label>
                                <input type="text" name="evaluado_nombre" required 
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1"
                                    value="{{ old('evaluado_nombre', $cita->evaluado_nombre) }}">
                            </div>
                            <div>
                                <label class="block font-medium text-sm text-gray-700">DPI / Identificación</label>
                                <input type="text" name="evaluado_dni" required 
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1"
                                    value="{{ old('evaluado_dni', $cita->evaluado_dni) }}">
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block font-medium text-sm text-gray-700">Empresa</label>
                            <input type="text" name="empresa" required 
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1"
                                value="{{ old('empresa', $cita->empresa) }}">
                        </div>

                        <!-- Configuración -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block font-medium text-sm text-gray-700">Fecha y Hora</label>
                                <input type="datetime-local" name="fecha_hora_programada" required 
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1"
                                    value="{{ old('fecha_hora_programada', $cita->fecha_hora_programada->format('Y-m-d\TH:i')) }}">
                            </div>

                            <div>
                                <label class="block font-medium text-sm text-gray-700">Asignar a Poligrafista</label>
                                <select name="asignado_a" 
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1">
                                    <option value="">-- Sin Asignar --</option>
                                    @foreach($poligrafistas as $poli)
                                        <option value="{{ $poli->id }}" {{ old('asignado_a', $cita->asignado_a) == $poli->id ? 'selected' : '' }}>
                                            {{ $poli->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block font-medium text-sm text-gray-700">Tipo de Proceso</label>
                            <select name="tipo_proceso_id" required
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1">
                                @foreach($tiposProceso as $tipo)
                                    <option value="{{ $tipo->id }}" {{ old('tipo_proceso_id', $cita->tipo_proceso_id) == $tipo->id ? 'selected' : '' }}>
                                        {{ $tipo->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Selector de Formato de Informe -->
                        <div class="mb-6">
                            <label for="config_informe_id" class="block font-medium text-sm text-gray-700">
                                📄 Formato de Entrevista / Informe
                            </label>
                            <select name="config_informe_id" id="config_informe_id"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1">
                                <option value="">-- Seleccione el tipo de evaluación --</option>
                                @foreach($formatos as $formato)
                                    <option value="{{ $formato->id }}" {{ old('config_informe_id', $cita->config_informe_id) == $formato->id ? 'selected' : '' }}>
                                        {{ $formato->nombre_plantilla }} ({{ $formato->clave_formato }})
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1">
                                Esto definirá qué preguntas se incluirán en la pre-entrevista y el informe final.
                            </p>
                            @error('config_informe_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Estado Actual (Solo Admin puede cambiarlo manualmente si quiere) -->
                        @if(Auth::user()->rol === 'ADMIN')
                        <div class="mb-6">
                            <label class="block font-medium text-sm text-gray-700">Estado Actual</label>
                            <select name="estado_actual" 
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1">
                                <option value="PROGRAMADO" {{ old('estado_actual', $cita->estado_actual) == 'PROGRAMADO' ? 'selected' : '' }}>PROGRAMADO</option>
                                <option value="PENDIENTE_LLEGADA" {{ old('estado_actual', $cita->estado_actual) == 'PENDIENTE_LLEGADA' ? 'selected' : '' }}>PENDIENTE LLEGADA</option>
                                <option value="EN_ENTREVISTA" {{ old('estado_actual', $cita->estado_actual) == 'EN_ENTREVISTA' ? 'selected' : '' }}>EN ENTREVISTA</option>
                                <option value="COMPLETADO" {{ old('estado_actual', $cita->estado_actual) == 'COMPLETADO' ? 'selected' : '' }}>COMPLETADO</option>
                                <option value="CANCELADO" {{ old('estado_actual', $cita->estado_actual) == 'CANCELADO' ? 'selected' : '' }}>CANCELADO</option>
                            </select>
                        </div>
                        @endif
                        <!-- Sección de Notas y Observaciones -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 border-t pt-6 mt-6">
                            
                            <!-- Notas de la Empresa -->
                            <div>
                                <label for="notas_empresa" class="block font-medium text-sm text-gray-700">
                                    🏢 Notas de la Empresa
                                </label>
                                <textarea name="notas_empresa" id="notas_empresa" rows="3"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1">
                                    {{ old('notas_empresa', $cita->notas_empresa) }}
                                </textarea>
                            </div>

                            <!-- Observaciones Generales -->
                            <div>
                                <label for="observaciones" class="block font-medium text-sm text-gray-700">
                                    📝 Observaciones del Candidato
                                </label>
                                <textarea name="observaciones" id="observaciones" rows="3"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1">
                                    {{ old('observaciones', $cita->observaciones) }}
                                </textarea>
                            </div>
                        </div>
                        <!-- Botones -->
                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('citas.show', $cita->id) }}" 
                               style="background-color: #D3D3D3; color: black; font-weight: bold; padding: 10px 20px; border-radius: 6px; text-decoration: none; margin-right: 10px;">
                                Cancelar
                            </a>
                            <button type="submit" 
                                style="background-color: #4CAF50; color: white; font-weight: bold; padding: 10px 20px; border-radius: 6px; border: none; cursor: pointer;">
                                💾 Guardar Cambios
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>