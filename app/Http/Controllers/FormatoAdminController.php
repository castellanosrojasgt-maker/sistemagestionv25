<?php

namespace App\Http\Controllers;

use App\Models\ConfigInforme;
use App\Models\PlantillaNarrativa;
use Illuminate\Http\Request;

class FormatoAdminController extends Controller
{
    /**
     * Listado de todos los formatos configurados.
     */
    public function index()
    {
        $formatos = ConfigInforme::orderBy('nombre_plantilla')->get();
        return view('admin.formatos.index', compact('formatos'));
    }

    /**
     * Mostrar formulario para crear un nuevo formato vacío.
     */
    public function create()
    {
        return view('admin.formatos.create');
    }

    /**
     * Guardar un nuevo formato.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_plantilla' => 'required|string|max:100',
            'clave_formato' => 'required|string|max:50|unique:config_informes,clave_formato',
            'activo' => 'nullable|boolean',
        ]);

        // Si el checkbox 'activo' no viene en el request, asumimos false (o true si prefieres por defecto)
        $validated['activo'] = $request->has('activo');

        $formato = ConfigInforme::create($validated);

        return redirect()->route('admin.formatos.edit', $formato->id)
            ->with('success', 'Formato creado exitosamente. Ahora configura las preguntas.');
    }

    /**
     * Mostrar el formulario para editar un formato (Seleccionar preguntas).
     */
    public function edit($id)
    {
        // Cargar el formato con sus relaciones
        $formato = ConfigInforme::with('detalles.plantilla')->findOrFail($id);
        
        // Obtener TODAS las plantillas activas agrupadas por tipo (MÉDICA, VICIOS, etc.)
        // Esto alimenta la columna izquierda de la vista
        $todasLasPlantillas = PlantillaNarrativa::where('activo', 1)
            ->orderBy('plantilla_tipo')
            ->orderBy('orden_impresion')
            ->get()
            ->groupBy('plantilla_tipo');
        
        // Obtener los IDs de las plantillas que YA están seleccionadas en este formato
        // Esto sirve para marcar los checkboxes como 'checked' al cargar la página
        $seleccionados = $formato->plantillas->pluck('id')->toArray();

        return view('admin.formatos.edit', compact('formato', 'todasLasPlantillas', 'seleccionados'));
    }

    /**
     * Guardar los cambios del formato (Qué preguntas incluye y configuración básica).
     */
        /**
     * Guardar los cambios del formato (Qué preguntas incluye).
     */
        public function update(Request $request, $id)
    {
        // 1. REGISTRO DE INICIO (Para confirmar que entramos aquí)
        \Log::info("=== INICIO UPDATE FORMATO ID: {$id} ===");
        \Log::info("Datos recibidos:", $request->all());

        try {
            // 2. OBTENER EL FORMATO
            $formato = ConfigInforme::findOrFail($id);
            \Log::info("Formato encontrado: " . $formato->nombre_plantilla);

            // 3. VALIDAR DATOS BÁSICOS
            $validated = $request->validate([
                'nombre_plantilla' => 'required|string|max:100',
                'clave_formato' => 'required|string|max:50|unique:config_informes,clave_formato,' . $id,
            ]);
            \Log::info("Validación pasada.");

            // 4. MANEJAR EL CHECKBOX 'ACTIVO'
            $validated['activo'] = $request->has('activo');

            // 5. ACTUALIZAR LA TABLA config_informes
            $resultadoUpdate = $formato->update($validated);
            \Log::info("Update formato resultado: " . ($resultadoUpdate ? 'ÉXITO' : 'FALLO'));

            // 6. PROCESAR LAS PLANTILLAS
            $plantillasIds = $request->input('plantillas', []);
            \Log::info("Plantillas crudas recibidas:", $plantillasIds);

            // FILTRO DE SEGURIDAD
            $plantillasLimpias = array_filter($plantillasIds, function($value) {
                return is_numeric($value) && $value > 0;
            });
            $plantillasLimpias = array_map('intval', $plantillasLimpias);
            \Log::info("Plantillas limpias para sync:", $plantillasLimpias);

            // 7. PREPARAR DATOS PARA SINCRONIZACIÓN
            $syncData = [];
            foreach ($plantillasLimpias as $index => $plantillaId) {
                $syncData[$plantillaId] = [
                    'orden_seccion' => $index + 1, 
                    'activo' => 1,
                    // Agregamos timestamps explícitos por si la tabla los requiere y no tiene defaults
                    'created_at' => now(), 
                    'updated_at' => now()
                ];
            }

            // 8. EJECUTAR SINCRONIZACIÓN
            \Log::info("Ejecutando sync con data:", $syncData);
            $resultadosSync = $formato->plantillas()->sync($syncData);
            \Log::info("Resultado del Sync:", $resultadosSync);

            // 9. VERIFICACIÓN FINAL
            $formato->load('plantillas');
            $cantidadRealEnBD = $formato->plantillas->count();
            \Log::info("Cantidad final en BD: {$cantidadRealEnBD}");

            // 10. ÉXITO TOTAL
            return redirect()->route('admin.formatos.index')
                ->with('success', "✅ ÉXITO TOTAL: Formato '{$formato->nombre_plantilla}' actualizado. Enviadas: " . count($plantillasLimpias) . ", Guardadas en BD: " . $cantidadRealEnBD . ". Sync: " . json_encode($resultadosSync));

        } catch (\Exception $e) {
            // 11. CAPTURA DE ERRORES (Si algo falla, nos dirá exactamente qué)
            \Log::error("ERROR CRÍTICO EN UPDATE FORMATO:", [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Mostrar el error en pantalla en lugar de fallar silenciosamente
            return back()->withErrors(['error' => "OCURRIÓ UN ERROR AL GUARDAR: " . $e->getMessage()]);
        }
    }
    public function destroy($id)
    {
        $formato = ConfigInforme::findOrFail($id);
        
        // Opcional: Verificar si hay citas usando este formato antes de borrar
        // if ($formato->citas()->count() > 0) { ... }

        $formato->delete();

        return redirect()->route('admin.formatos.index')
            ->with('success', 'Formato eliminado correctamente.');
    }
}