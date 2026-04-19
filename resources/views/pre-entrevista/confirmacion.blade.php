<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pre-Entrevista Completada</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-lg shadow-md p-8 text-center">
                <!-- Icono de éxito -->
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-6">
                    <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>

                <h1 class="text-2xl font-bold text-gray-800 mb-4">
                    ¡Pre-Entrevista Completada!
                </h1>
                
                <p class="text-gray-600 mb-6">
                    Tus respuestas han sido guardadas exitosamente.
                </p>

                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <p class="text-sm text-gray-700">
                        <strong>Candidato:</strong> {{ $cita->evaluado_nombre }}<br>
                        <strong>Empresa:</strong> {{ $cita->empresa }}<br>
                        <strong>Fecha:</strong> {{ now()->format('d/m/Y H:i') }}
                    </p>
                </div>

                <p class="text-sm text-gray-500">
                    El evaluador tendrá acceso a tus respuestas durante el proceso de entrevista.
                </p>

                <div class="mt-8">
                    <a href="{{ route('pre.entrevista.form', $cita->token_pre_entrevista) }}" 
                       class="text-blue-600 hover:text-blue-800 text-sm">
                        Volver a la pre-entrevista
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
