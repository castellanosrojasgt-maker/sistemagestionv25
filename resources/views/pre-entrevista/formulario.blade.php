<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pre-Entrevista Laboral - {{ $cita->evaluado_nombre }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto">
            <!-- Encabezado -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h1 class="text-2xl font-bold text-gray-800 mb-2">
                    📋 Pre-Entrevista Laboral
                </h1>
                <p class="text-gray-600">
                    Por favor, completa todos los campos con información verídica y actualizada.
                </p>

                <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm bg-gray-50 p-4 rounded-lg">
                    <div>
                        <span class="font-semibold text-gray-700">Candidato:</span><br>
                        <span class="text-gray-900">{{ $cita->evaluado_nombre }}</span>
                    </div>
                    <div>
                        <span class="font-semibold text-gray-700">Empresa:</span><br>
                        <span class="text-gray-900">{{ $cita->empresa }}</span>
                    </div>
                    <div>
                        <span class="font-semibold text-gray-700">Puesto:</span><br>
                        <span class="text-gray-900">{{ $cita->perfil_puesto ?? 'No especificado' }}</span>
                    </div>
                    <div>
                        <span class="font-semibold text-gray-700">Proceso:</span><br>
                        <span class="text-gray-900">{{ $cita->tipoProceso->nombre ?? 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="font-semibold text-gray-700">Modalidad:</span><br>
                        <span class="text-gray-900">{{ $cita->tipoEvaluacion->nombre ?? 'Presencial' }}</span>
                    </div>
                </div>
            </div>

            <!-- Formulario -->
            <form method="POST" action="{{ route('pre.entrevista.guardar', $cita->token_pre_entrevista) }}"
                  class="bg-white rounded-lg shadow-md p-6"
                  id="preEntrevistaForm">
                @csrf

                <!-- Instrucciones -->
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded-r-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700">
                                <strong>Importante:</strong> Todos los campos marcados con <span class="text-red-500">*</span> son obligatorios. 
                                Asegúrate de revisar tu información antes de enviar. El tiempo estimado de completado es de 15-20 minutos.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- SECCIÓN 1: DATOS PERSONALES -->
                <!-- ========================================== -->
                <div class="mb-8">
                    <h2 class="text-lg font-bold text-gray-800 mb-4 border-b-2 border-blue-500 pb-2 flex items-center">
                        <span class="text-2xl mr-2">👤</span>
                        Datos Personales
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Nombre Completo -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                Nombre Completo <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="evaluado_nombre" 
                                   required
                                   value="{{ old('evaluado_nombre', $datosPersonalesPrevios['nombre'] ?? $datosPrevios['evaluado_nombre'] ?? $cita->evaluado_nombre) }}"
                                   class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                                   placeholder="Escribe tu nombre completo como aparece en tu DPI">
                            @error('evaluado_nombre') 
                                <span class="text-red-500 text-sm">{{ $message }}</span> 
                            @enderror
                        </div>

                        <!-- DPI / Identificación -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                DPI / Identificación <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="evaluado_dni" 
                                   required
                                   value="{{ old('evaluado_dni', $datosPersonalesPrevios['dni'] ?? $datosPrevios['evaluado_dni'] ?? $cita->evaluado_dni) }}"
                                   class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                                   placeholder="Ej: 1234 56789 1234">
                            @error('evaluado_dni') 
                                <span class="text-red-500 text-sm">{{ $message }}</span> 
                            @enderror
                        </div>

                        <!-- Fecha de Nacimiento -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                Fecha de Nacimiento
                            </label>
                            <input type="date" 
                                   name="fecha_nacimiento"
                                   value="{{ old('fecha_nacimiento', $datosPersonalesPrevios['fecha_nacimiento'] ?? $datosPrevios['fecha_nacimiento'] ?? '') }}"
                                   class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                        </div>

                        <!-- Lugar de Nacimiento -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                Lugar de Nacimiento
                            </label>
                            <input type="text" 
                                   name="lugar_nacimiento"
                                   value="{{ old('lugar_nacimiento', $datosPersonalesPrevios['lugar_nacimiento'] ?? $datosPrevios['lugar_nacimiento'] ?? '') }}"
                                   class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                                   placeholder="Municipio, Departamento">
                        </div>

                        <!-- Nacionalidad -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                Nacionalidad
                            </label>
                            <input type="text" 
                                   name="nacionalidad"
                                   value="{{ old('nacionalidad', $datosPersonalesPrevios['nacionalidad'] ?? $datosPrevios['nacionalidad'] ?? 'Guatemalteca') }}"
                                   class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                        </div>

                        <!-- Estado Civil -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                Estado Civil
                            </label>
                            <select name="estado_civil"
                                    class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                                <option value="">Seleccione...</option>
                                <option value="Soltero(a)" {{ old('estado_civil', $datosPersonalesPrevios['estado_civil'] ?? ($datosPrevios['estado_civil'] ?? '')) == 'Soltero(a)' ? 'selected' : '' }}>Soltero(a)</option>
                                <option value="Casado(a)" {{ old('estado_civil', $datosPersonalesPrevios['estado_civil'] ?? ($datosPrevios['estado_civil'] ?? '')) == 'Casado(a)' ? 'selected' : '' }}>Casado(a)</option>
                                <option value="Unión Libre" {{ old('estado_civil', $datosPersonalesPrevios['estado_civil'] ?? ($datosPrevios['estado_civil'] ?? '')) == 'Unión Libre' ? 'selected' : '' }}>Unión Libre</option>
                                <option value="Divorciado(a)" {{ old('estado_civil', $datosPersonalesPrevios['estado_civil'] ?? ($datosPrevios['estado_civil'] ?? '')) == 'Divorciado(a)' ? 'selected' : '' }}>Divorciado(a)</option>
                                <option value="Viudo(a)" {{ old('estado_civil', $datosPersonalesPrevios['estado_civil'] ?? ($datosPrevios['estado_civil'] ?? '')) == 'Viudo(a)' ? 'selected' : '' }}>Viudo(a)</option>
                            </select>
                        </div>

                        <!-- Teléfono -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                Teléfono
                            </label>
                            <input type="text" 
                                   name="telefono"
                                   value="{{ old('telefono', $datosPersonalesPrevios['telefono'] ?? $datosPrevios['telefono'] ?? '') }}"
                                   class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                                   placeholder="Ej: 5555-5555">
                            @error('telefono') 
                                <span class="text-red-500 text-sm">{{ $message }}</span> 
                            @enderror
                        </div>

                        <!-- Dirección Completa -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                Dirección Completa <span class="text-red-500">*</span>
                            </label>
                            <textarea name="direccion" 
                                      rows="2"
                                      required
                                      class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                                      placeholder="Dirección completa incluyendo calle, zona, municipio y departamento">{{ old('direccion', $datosPersonalesPrevios['direccion'] ?? $datosPrevios['direccion'] ?? '') }}</textarea>
                            @error('direccion') 
                                <span class="text-red-500 text-sm">{{ $message }}</span> 
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- SECCIÓN 2: RELACIONES FAMILIARES -->
                <!-- ========================================== -->
                <div class="mb-8">
                    <h2 class="text-lg font-bold text-gray-800 mb-4 border-b-2 border-blue-500 pb-2 flex items-center">
                        <span class="text-2xl mr-2">👨‍👩‍‍</span>
                        Relaciones Familiares
                        <span class="text-sm font-normal text-gray-500 ml-2">(Opcional - Puedes agregar múltiples familiares)</span>
                    </h2>

                    <div id="familiares-container" class="space-y-4">
                        <!-- Los familiares se agregarán aquí dinámicamente -->
                    </div>

                    <button type="button" 
                            onclick="agregarFamiliar()"
                            class="mt-4 bg-green-50 hover:bg-green-100 text-green-700 font-semibold py-2 px-4 border border-green-500 rounded-md transition duration-150 ease-in-out flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Agregar Familiar
                    </button>
                </div>

                <!-- ========================================== -->
                <!-- SECCIÓN 3: HISTORIAL ACADÉMICO -->
                <!-- ========================================== -->
                <div class="mb-8">
                    <h2 class="text-lg font-bold text-gray-800 mb-4 border-b-2 border-blue-500 pb-2 flex items-center">
                        <span class="text-2xl mr-2">🎓</span>
                        Historial Académico
                        <span class="text-sm font-normal text-gray-500 ml-2">(Opcional - Agrega tus estudios)</span>
                    </h2>

                    <div id="academicos-container" class="space-y-4">
                        <!-- Los registros académicos se agregarán aquí dinámicamente -->
                    </div>

                    <button type="button" 
                            onclick="agregarAcademico()"
                            class="mt-4 bg-green-50 hover:bg-green-100 text-green-700 font-semibold py-2 px-4 border border-green-500 rounded-md transition duration-150 ease-in-out flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Agregar Estudio
                    </button>
                </div>

                <!-- ========================================== -->
                <!-- SECCIÓN 4: EXPERIENCIA LABORAL -->
                <!-- ========================================== -->
                <div class="mb-8">
                    <h2 class="text-lg font-bold text-gray-800 mb-4 border-b-2 border-blue-500 pb-2 flex items-center">
                        <span class="text-2xl mr-2">💼</span>
                        Experiencia Laboral
                        <span class="text-sm font-normal text-gray-500 ml-2">(Opcional - Agrega tus últimos empleos)</span>
                    </h2>

                    <div id="experiencias-container" class="space-y-4">
                        <!-- Las experiencias se agregarán aquí dinámicamente -->
                    </div>

                    <button type="button"
                            onclick="agregarExperiencia()"
                            class="mt-4 bg-green-50 hover:bg-green-100 text-green-700 font-semibold py-2 px-4 border border-green-500 rounded-md transition duration-150 ease-in-out flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Agregar Empleo
                    </button>
                </div>

                <!-- ========================================== -->
                <!-- SECCIÓN 5: SITUACIÓN FINANCIERA Y DEUDAS -->
                <!-- ========================================== -->
                <div class="mb-8">
                    <h2 class="text-lg font-bold text-gray-800 mb-4 border-b-2 border-purple-500 pb-2 flex items-center">
                        <span class="text-2xl mr-2">💰</span>
                        Situación Financiera y Deudas
                        <span class="text-sm font-normal text-gray-500 ml-2">(Reporta todas tus deudas actuales)</span>
                    </h2>

                    <!-- Información importante -->
                    <div class="bg-purple-50 border-l-4 border-purple-500 p-4 mb-6 rounded-r-lg">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-purple-700">
                                    <strong>Importante:</strong> Es obligatorio reportar TODAS las deudas actuales. Si NO tienes deudas, marca la casilla inferior "No tengo deudas".
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Checkbox "No tengo deudas" -->
                    <div class="bg-green-50 border-2 border-green-300 p-4 rounded-lg mb-6">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="checkbox" 
                                   id="no_tengo_deudas" 
                                   name="no_tengo_deudas" 
                                   value="1"
                                   class="h-5 w-5 text-green-600 focus:ring-green-500 border-gray-300 rounded"
                                   onchange="toggleDeudasSection()">
                            <span class="ml-3 text-sm font-bold text-green-800">
                                ✅ No tengo deudas ni obligaciones financieras pendientes
                            </span>
                        </label>
                        <p class="text-xs text-green-600 mt-2 ml-8">
                            Marca esta opción si NO tienes préstamos, tarjetas de crédito, ni otras deudas.
                        </p>
                    </div>

                    <!-- Contenedor de deudas (se oculta si no tiene deudas) -->
                    <div id="deudas-container-wrapper">
                        <div id="deudas-container" class="space-y-4">
                            <!-- Las deudas se agregarán aquí dinámicamente -->
                        </div>

                        <button type="button"
                                id="btn-agregar-deuda"
                                onclick="agregarDeuda()"
                                class="mt-4 bg-purple-50 hover:bg-purple-100 text-purple-700 font-semibold py-2 px-4 border border-purple-500 rounded-md transition duration-150 ease-in-out flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            + Agregar Deuda
                        </button>
                    </div>

                    <!-- Mensaje cuando no tiene deudas -->
                    <div id="no-deudas-message" class="hidden bg-green-100 border-2 border-green-400 p-6 rounded-lg text-center">
                        <div class="flex justify-center mb-3">
                            <svg class="w-12 h-12 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <p class="text-lg font-bold text-green-800">Has indicado que NO tienes deudas</p>
                        <p class="text-sm text-green-600 mt-2">Esta información se reportará en tu evaluación financiera.</p>
                        <button type="button" 
                                onclick="toggleDeudasSection()" 
                                class="mt-4 text-sm text-green-700 underline hover:text-green-900">
                            Corregir (agregar deudas)
                        </button>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- SECCIÓN 6: CUESTIONARIO -->
                <!-- ========================================== -->
                <div class="mb-8">
                    <h2 class="text-lg font-bold text-gray-800 mb-4 border-b-2 border-blue-500 pb-2 flex items-center">
                        <span class="text-2xl mr-2">❓</span>
                        Cuestionario de Pre-Entrevista
                    </h2>

                    <div class="space-y-6">
                        @forelse($preguntas as $index => $pregunta)
                            <div class="border-b border-gray-200 pb-6">
                                <label class="block text-sm font-semibold text-gray-800 mb-2">
                                    <span class="text-blue-600 mr-2">{{ $index + 1 }}.</span>
                                    {{ $pregunta->titulo_pregunta }}
                                    @if($pregunta->plantilla_tipo === 'MEDICA')
                                        <span class="ml-2 text-xs bg-red-100 text-red-600 px-2 py-1 rounded">Médica</span>
                                    @elseif($pregunta->plantilla_tipo === 'FAMILIAR')
                                        <span class="ml-2 text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded">Familiar</span>
                                    @elseif($pregunta->plantilla_tipo === 'LABORAL')
                                        <span class="ml-2 text-xs bg-green-100 text-green-600 px-2 py-1 rounded">Laboral</span>
                                    @endif
                                </label>
                                <textarea
                                    name="pregunta_{{ $pregunta->id }}"
                                    rows="4"
                                    required
                                    class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm @error('pregunta_' . $pregunta->id) border-red-500 @enderror"
                                    placeholder="Escribe tu respuesta aquí...">{{ old('pregunta_' . $pregunta->id, $datosPrevios['pregunta_' . $pregunta->id] ?? '') }}</textarea>
                                @error('pregunta_' . $pregunta->id)
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        @empty
                            <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded-r-lg">
                                <p class="text-yellow-700">
                                    ⚠️ No hay preguntas configuradas para este proceso. Contacta al administrador.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Botón de envío -->
                <div class="mt-8 flex items-center justify-between border-t-2 border-gray-200 pt-6">
                    <p class="text-sm text-gray-500">
                        <svg class="inline w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        Al enviar, declaras que la información proporcionada es verídica y aceptas que será utilizada para el proceso de evaluación.
                    </p>
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition duration-150 ease-in-out transform hover:scale-105">
                        ✅ Enviar Respuestas
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- TEMPLATES PARA JAVASCRIPT -->
    <!-- ========================================== -->
    
    <!-- Template para Familiar -->
    <template id="template-familiar">
        <div class="familiar-item bg-gray-50 p-4 rounded-lg border border-gray-200 relative">
            <button type="button" 
                    onclick="eliminarFamiliar(this)"
                    class="absolute top-2 right-2 text-red-500 hover:text-red-700 hover:bg-red-50 p-1 rounded">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nombre</label>
                    <input type="text" name="familiares[][nombre]" 
                           class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                           placeholder="Nombre completo">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Parentesco</label>
                    <input type="text" name="familiares[][parentesco]" 
                           class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                           placeholder="Ej: Padre, Madre, Hermano...">
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex items-center">
                        <input type="checkbox" name="familiares[][vive_con_el]" value="1" 
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label class="ml-2 text-sm text-gray-700">Vive con él/ella</label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="familiares[][trabaja_en_empresa]" value="1" 
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label class="ml-2 text-sm text-gray-700">Trabaja en la empresa</label>
                    </div>
                </div>
            </div>
            <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Empresa (si trabaja allí)</label>
                    <input type="text" name="familiares[][empresa_nombre]" 
                           class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                           placeholder="Nombre de la empresa">
                </div>
            </div>
        </div>
    </template>

    <!-- Template para Historial Académico -->
    <template id="template-academico">
        <div class="academico-item bg-gray-50 p-4 rounded-lg border border-gray-200 relative">
            <button type="button" 
                    onclick="eliminarAcademico(this)"
                    class="absolute top-2 right-2 text-red-500 hover:text-red-700 hover:bg-red-50 p-1 rounded">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nivel de Estudios</label>
                    <select name="academicos[][nivel]" 
                            class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                        <option value="">Seleccione...</option>
                        <option value="Primaria">Primaria</option>
                        <option value="Secundaria/Bachillerato">Secundaria/Bachillerato</option>
                        <option value="Técnico">Técnico</option>
                        <option value="Universitario">Universitario</option>
                        <option value="Maestría">Maestría</option>
                        <option value="Doctorado">Doctorado</option>
                        <option value="Curso/Certificación">Curso/Certificación</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Institución</label>
                    <input type="text" name="academicos[][institucion]" 
                           class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                           placeholder="Nombre de la institución educativa">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Título/Certificado</label>
                    <input type="text" name="academicos[][titulo]" 
                           class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                           placeholder="Ej: Bachiller en Ciencias, Técnico en...">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Estado</label>
                    <select name="academicos[][estado]" 
                            class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                        <option value="">Seleccione...</option>
                        <option value="En curso">En curso</option>
                        <option value="Completado">Completado</option>
                        <option value="Abandonado">Abandonado</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Año de Inicio</label>
                    <input type="number" name="academicos[][anio_inicio]" 
                           class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                           placeholder="Ej: 2018" min="1950" max="2100">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Año de Fin</label>
                    <input type="number" name="academicos[][anio_fin]" 
                           class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                           placeholder="Ej: 2022" min="1950" max="2100">
                </div>
            </div>
        </div>
    </template>

    <!-- Template para Experiencia Laboral -->
    <template id="template-experiencia">
        <div class="experiencia-item bg-gray-50 p-4 rounded-lg border border-gray-200 relative">
            <button type="button" 
                    onclick="eliminarExperiencia(this)"
                    class="absolute top-2 right-2 text-red-500 hover:text-red-700 hover:bg-red-50 p-1 rounded">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Empresa</label>
                    <input type="text" name="experiencias[][empresa]" 
                           class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                           placeholder="Nombre de la empresa">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Puesto</label>
                    <input type="text" name="experiencias[][puesto]" 
                           class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                           placeholder="Cargo o puesto">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Fecha Inicio</label>
                    <input type="month" name="experiencias[][fecha_inicio]" 
                           class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Fecha Fin</label>
                    <input type="month" name="experiencias[][fecha_fin]" 
                           class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Jefe Inmediato</label>
                    <input type="text" name="experiencias[][jefe_inmediato]" 
                           class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                           placeholder="Nombre del supervisor">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Salario</label>
                    <input type="text" name="experiencias[][salario]" 
                           class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                           placeholder="Ej: Q.5000.00">
                </div>
            </div>
            <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Motivo de Retiro</label>
                    <textarea name="experiencias[][motivo_retiro]" rows="2"
                              class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                              placeholder="¿Por qué dejaste este empleo?"></textarea>
                </div>
            </div>
        </div>
    </template>

    <!-- Template para Deudas -->
    <template id="template-deuda">
        <div class="deuda-item bg-white p-4 rounded-lg border-2 border-purple-200 relative">
            <button type="button" 
                    onclick="eliminarDeuda(this)"
                    class="absolute top-2 right-2 text-red-500 hover:text-red-700 hover:bg-red-50 p-1 rounded">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
            
            <h4 class="text-md font-bold text-purple-700 mb-3 flex items-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"/>
                    <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"/>
                </svg>
                Deuda #<span class="deuda-index">1</span>
            </h4>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Tipo de Deuda -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tipo de Deuda <span class="text-red-500">*</span></label>
                    <select name="deudas[][tipo_deuda]" required
                            class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-md shadow-sm">
                        <option value="">Seleccione...</option>
                        <option value="Prestamo Bancario">Préstamo Bancario</option>
                        <option value="Tarjeta Credito">Tarjeta de Crédito</option>
                        <option value="Credito Consumo">Crédito de Consumo</option>
                        <option value="Prestamo Particular">Préstamo Particular</option>
                        <option value="Hipoteca">Hipoteca</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>
                
                <!-- Monto Total -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Monto Total (Q.) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" name="deudas[][monto_total]" required
                           class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-md shadow-sm"
                           placeholder="Ej: 50000.00">
                </div>
                
                <!-- Cuota Mensual -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Cuota Mensual (Q.) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" name="deudas[][cuota_mensual]" required
                           class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-md shadow-sm"
                           placeholder="Ej: 1500.00">
                </div>
                
                <!-- Fecha Inicio -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Fecha de Inicio</label>
                    <input type="month" name="deudas[][fecha_inicio]"
                           class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-md shadow-sm">
                </div>
                
                <!-- Fecha Fin -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Fecha de Fin</label>
                    <input type="month" name="deudas[][fecha_fin]"
                           class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-md shadow-sm">
                </div>
                
                <!-- Propósito -->
                <div class="md:col-span-3">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Propósito de la Deuda</label>
                    <textarea name="deudas[][proposito]" rows="2"
                              class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-md shadow-sm"
                              placeholder="Ej: Compra de vehículo, gastos médicos, consolidación de deudas..."></textarea>
                </div>
                
                <!-- Estado al Día -->
                <div class="md:col-span-3">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">¿Está al día con los pagos? <span class="text-red-500">*</span></label>
                    <div class="flex gap-6">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="radio" name="deudas[][estado_al_dia]" value="1" required
                                   class="text-green-600 focus:ring-green-500 h-4 w-4"
                                   onchange="toggleTiempoAtraso(this, false)">
                            <span class="ml-2 text-sm font-medium text-gray-700">✅ Sí, estoy al día</span>
                        </label>
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="radio" name="deudas[][estado_al_dia]" value="0" required
                                   class="text-red-600 focus:ring-red-500 h-4 w-4"
                                   onchange="toggleTiempoAtraso(this, true)">
                            <span class="ml-2 text-sm font-medium text-gray-700">❌ No, tengo atraso</span>
                        </label>
                    </div>
                </div>
                
                <!-- Tiempo de Atraso (Condicional) -->
                <div class="md:col-span-3 tiempo-atraso-container hidden">
                    <label class="block text-sm font-semibold text-red-700 mb-1">
                        ⚠️ Tiempo de Atraso <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="deudas[][tiempo_atraso]"
                           class="w-full border-red-300 focus:border-red-500 focus:ring-red-500 rounded-md shadow-sm"
                           placeholder="Ej: 2 meses, 3 cuotas pendientes...">
                    <p class="text-xs text-red-600 mt-1">Este campo es obligatorio si la deuda está atrasada.</p>
                </div>
            </div>
        </div>
    </template>

    <!-- ========================================== -->
    <!-- JAVASCRIPT -->
    <!-- ========================================== -->
    <script>
        let familiarCount = 0;
        let experienciaCount = 0;
        let academicoCount = 0;
        let deudaCount = 0;

        // Agregar Familiar
        function agregarFamiliar() {
            const template = document.getElementById('template-familiar');
            const container = document.getElementById('familiares-container');
            const clone = template.content.cloneNode(true);

            // Agregar índice a los nombres para ordenamiento
            const inputs = clone.querySelectorAll('input');
            inputs.forEach(input => {
                const name = input.getAttribute('name');
                if (name) {
                    input.setAttribute('name', name.replace('[]', `[${familiarCount}]`));
                }
            });

            container.appendChild(clone);
            familiarCount++;
        }

        // Eliminar Familiar
        function eliminarFamiliar(button) {
            const item = button.closest('.familiar-item');
            item.remove();
        }

        // Agregar Historial Académico
        function agregarAcademico() {
            const template = document.getElementById('template-academico');
            const container = document.getElementById('academicos-container');
            const clone = template.content.cloneNode(true);

            // Agregar índice a los nombres para ordenamiento
            const inputs = clone.querySelectorAll('input, select');
            inputs.forEach(input => {
                const name = input.getAttribute('name');
                if (name) {
                    input.setAttribute('name', name.replace('[]', `[${academicoCount}]`));
                }
            });

            container.appendChild(clone);
            academicoCount++;
        }

        // Eliminar Historial Académico
        function eliminarAcademico(button) {
            const item = button.closest('.academico-item');
            item.remove();
        }

        // Agregar Experiencia
        function agregarExperiencia() {
            const template = document.getElementById('template-experiencia');
            const container = document.getElementById('experiencias-container');
            const clone = template.content.cloneNode(true);

            // Agregar índice a los nombres para ordenamiento
            const inputs = clone.querySelectorAll('input, textarea');
            inputs.forEach(input => {
                const name = input.getAttribute('name');
                if (name) {
                    input.setAttribute('name', name.replace('[]', `[${experienciaCount}]`));
                }
            });

            container.appendChild(clone);
            experienciaCount++;
        }

        // Eliminar Experiencia
        function eliminarExperiencia(button) {
            const item = button.closest('.experiencia-item');
            item.remove();
        }

        // ==========================================
        // FUNCIONES PARA DEUDAS
        // ==========================================
        
        // Agregar Deuda
        function agregarDeuda() {
            const template = document.getElementById('template-deuda');
            const container = document.getElementById('deudas-container');
            const clone = template.content.cloneNode(true);
            
            // Actualizar índice de la deuda
            const indexSpan = clone.querySelector('.deuda-index');
            if (indexSpan) {
                indexSpan.textContent = deudaCount + 1;
            }
            
            // Agregar índice a los nombres para ordenamiento
            const inputs = clone.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                const name = input.getAttribute('name');
                if (name) {
                    input.setAttribute('name', name.replace('[]', `[${deudaCount}]`));
                }
                // Agregar evento para toggle de tiempo de atraso
                if (name && name.includes('estado_al_dia')) {
                    const value = input.getAttribute('value');
                    if (value === '0') {
                        input.setAttribute('onchange', 'toggleTiempoAtraso(this, true)');
                    } else {
                        input.setAttribute('onchange', 'toggleTiempoAtraso(this, false)');
                    }
                }
            });
            
            container.appendChild(clone);
            deudaCount++;
        }

        // Eliminar Deuda
        function eliminarDeuda(button) {
            const item = button.closest('.deuda-item');
            item.remove();
            // Reordenar índices
            reindexDeudas();
        }

        // Reindexar deudas después de eliminar
        function reindexDeudas() {
            const items = document.querySelectorAll('.deuda-item');
            items.forEach((item, index) => {
                // Actualizar número de deuda
                const indexSpan = item.querySelector('.deuda-index');
                if (indexSpan) {
                    indexSpan.textContent = index + 1;
                }
                
                // Actualizar nombres de inputs
                const inputs = item.querySelectorAll('input, select, textarea');
                inputs.forEach(input => {
                    const name = input.getAttribute('name');
                    if (name) {
                        const newName = name.replace(/deudas\[\d+\]/, `deudas[${index}]`);
                        input.setAttribute('name', newName);
                    }
                });
            });
            deudaCount = items.length;
        }

        // Toggle Tiempo de Atraso
        function toggleTiempoAtraso(radio, mostrar) {
            const deudaItem = radio.closest('.deuda-item');
            const atrasoContainer = deudaItem.querySelector('.tiempo-atraso-container');
            const atrasoInput = deudaItem.querySelector('input[name*="tiempo_atraso"]');
            
            if (mostrar) {
                atrasoContainer.classList.remove('hidden');
                atrasoInput.required = true;
            } else {
                atrasoContainer.classList.add('hidden');
                atrasoInput.required = false;
                atrasoInput.value = '';
            }
        }

        // Toggle Sección de Deudas (No tengo deudas)
        function toggleDeudasSection() {
            const checkbox = document.getElementById('no_tengo_deudas');
            const wrapper = document.getElementById('deudas-container-wrapper');
            const message = document.getElementById('no-deudas-message');
            const btnAgregar = document.getElementById('btn-agregar-deuda');
            const container = document.getElementById('deudas-container');
            
            if (checkbox.checked) {
                // Ocultar sección de deudas
                wrapper.classList.add('hidden');
                message.classList.remove('hidden');
                
                // Deshabilitar inputs de deudas existentes
                const inputs = container.querySelectorAll('input, select, textarea');
                inputs.forEach(input => {
                    input.disabled = true;
                    input.removeAttribute('required');
                });
            } else {
                // Mostrar sección de deudas
                wrapper.classList.remove('hidden');
                message.classList.add('hidden');
                
                // Habilitar inputs (pero no son required si no hay deudas agregadas)
                const inputs = container.querySelectorAll('input, select, textarea');
                inputs.forEach(input => {
                    input.disabled = false;
                });
            }
        }

        // Validar formulario antes de enviar
        document.getElementById('preEntrevistaForm').addEventListener('submit', function(e) {
            const submitButton = this.querySelector('button[type="submit"]');
            submitButton.disabled = true;
            submitButton.innerHTML = '⏳ Enviando...';
            
            // Opcional: Validar que al menos haya una pregunta respondida
            const textareas = this.querySelectorAll('textarea[required]');
            let todasRespondidas = true;
            
            textareas.forEach(textarea => {
                if (!textarea.value.trim()) {
                    todasRespondidas = false;
                    textarea.classList.add('border-red-500');
                } else {
                    textarea.classList.remove('border-red-500');
                }
            });
            
            if (!todasRespondidas) {
                e.preventDefault();
                submitButton.disabled = false;
                submitButton.innerHTML = '✅ Enviar Respuestas';
                alert('Por favor, responde todas las preguntas del cuestionario.');
            }
        });

        // Cargar datos previos si existen (para cuando hay error de validación)
        document.addEventListener('DOMContentLoaded', function() {
            // Si hay familiares previos en el JSON, cargarlos
            @if(isset($datosPrevios['familiares']) && is_array($datosPrevios['familiares']))
                @foreach($datosPrevios['familiares'] as $index => $familiar)
                    agregarFamiliar();
                    const familiars = document.querySelectorAll('.familiar-item');
                    const lastFamiliar = familiars[familiares.length - 1];
                    if (lastFamiliar) {
                        lastFamiliar.querySelector('input[name="familiares[{{ $index }}][nombre]"]').value = '{{ $familiar['nombre'] ?? '' }}';
                        lastFamiliar.querySelector('input[name="familiares[{{ $index }}][parentesco]"]').value = '{{ $familiar['parentesco'] ?? '' }}';
                        @if(!empty($familiar['vive_con_el']))
                            lastFamiliar.querySelector('input[name="familiares[{{ $index }}][vive_con_el]"]').checked = true;
                        @endif
                        @if(!empty($familiar['trabaja_en_empresa']))
                            lastFamiliar.querySelector('input[name="familiares[{{ $index }}][trabaja_en_empresa]"]').checked = true;
                        @endif
                        lastFamiliar.querySelector('input[name="familiares[{{ $index }}][empresa_nombre]"]').value = '{{ $familiar['empresa_nombre'] ?? '' }}';
                    }
                @endforeach
            @endif

            // Si hay experiencias previas en el JSON, cargarlas
            @if(isset($datosPrevios['experiencias']) && is_array($datosPrevios['experiencias']))
                @foreach($datosPrevios['experiencias'] as $index => $experiencia)
                    agregarExperiencia();
                    const experiencias = document.querySelectorAll('.experiencia-item');
                    const lastExperiencia = experiencias[experiencias.length - 1];
                    if (lastExperiencia) {
                        lastExperiencia.querySelector('input[name="experiencias[{{ $index }}][empresa]"]').value = '{{ $experiencia['empresa'] ?? '' }}';
                        lastExperiencia.querySelector('input[name="experiencias[{{ $index }}][puesto]"]').value = '{{ $experiencia['puesto'] ?? '' }}';
                        lastExperiencia.querySelector('input[name="experiencias[{{ $index }}][fecha_inicio]"]').value = '{{ $experiencia['fecha_inicio'] ?? '' }}';
                        lastExperiencia.querySelector('input[name="experiencias[{{ $index }}][fecha_fin]"]').value = '{{ $experiencia['fecha_fin'] ?? '' }}';
                        lastExperiencia.querySelector('input[name="experiencias[{{ $index }}][jefe_inmediato]"]').value = '{{ $experiencia['jefe_inmediato'] ?? '' }}';
                        lastExperiencia.querySelector('input[name="experiencias[{{ $index }}][salario]"]').value = '{{ $experiencia['salario'] ?? '' }}';
                        lastExperiencia.querySelector('textarea[name="experiencias[{{ $index }}][motivo_retiro]"]').value = '{{ $experiencia['motivo_retiro'] ?? '' }}';
                    }
                @endforeach
            @endif
        });
    </script>
</body>
</html>
