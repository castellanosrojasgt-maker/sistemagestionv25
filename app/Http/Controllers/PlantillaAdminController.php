<?php

namespace App\Http\Controllers;

use App\Models\PlantillaNarrativa;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlantillaAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = PlantillaNarrativa::query();

        // Filtros
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('titulo_pregunta', 'like', "%{$search}%")
                  ->orWhere('campo_json_key', 'like', "%{$search}%");
            });
        }
        if ($request->has('tipo') && $request->tipo != '') {
            $query->where('plantilla_tipo', $request->tipo);
        }

        $preguntas = $query->orderBy('plantilla_tipo')->orderBy('orden_impresion')->paginate(20);
        $tipos = PlantillaNarrativa::selectRaw('DISTINCT plantilla_tipo')->pluck('plantilla_tipo');

        return view('admin.plantillas.index', compact('preguntas', 'tipos'));
    }

    public function create()
    {
        return view('admin.plantillas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo_pregunta' => 'required|string|max:255',
            'titulo_informe' => 'required|string|max:255',
            'plantilla_tipo' => 'required|string',
            'texto_si' => 'required|string',
            'texto_no' => 'required|string',
            'orden_impresion' => 'required|integer',
            'es_riesgo_critico' => 'boolean',
            'activo' => 'boolean',
            'visible_pre_entrevista' => 'boolean',
        ]);

        // Generar clave única automática si no se provee
        $validated['campo_json_key'] = $request->campo_json_key
            ? Str::slug($request->campo_json_key, '_')
            : Str::slug(Str::limit($request->titulo_pregunta, 30), '_') . '_' . time();

        PlantillaNarrativa::create($validated);

        return redirect()->route('admin.plantillas.index')->with('success', 'Pregunta creada exitosamente.');
    }

    public function edit($id)
    {
        $item = PlantillaNarrativa::findOrFail($id);
        return view('admin.plantillas.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = PlantillaNarrativa::findOrFail($id);

        $validated = $request->validate([
            'titulo_pregunta' => 'required|string|max:255',
            'titulo_informe' => 'required|string|max:255',
            'plantilla_tipo' => 'required|string',
            'texto_si' => 'required|string',
            'texto_no' => 'required|string',
            'orden_impresion' => 'required|integer',
            'es_riesgo_critico' => 'boolean',
            'activo' => 'boolean',
            'visible_pre_entrevista' => 'boolean',
        ]);

        $item->update($validated);

        return redirect()->route('admin.plantillas.index')->with('success', 'Pregunta actualizada correctamente.');
    }

    public function toggleActivo($id)
    {
        $item = PlantillaNarrativa::findOrFail($id);
        $item->activo = !$item->activo;
        $item->save();
        return back()->with('success', 'Estado actualizado.');
    }

    // Eliminación lógica (solo desactiva o podrías borrar físicamente si no tiene relaciones)
    public function destroy($id)
    {
        $item = PlantillaNarrativa::findOrFail($id);
        // Verificar si está en uso en algún formato (opcional pero recomendado)
        if ($item->formatos()->count() > 0) {
            return back()->withErrors(['error' => 'No se puede eliminar porque está asignada a uno o más formatos. Desactívela en su lugar.']);
        }
        
        $item->delete();
        return redirect()->route('admin.plantillas.index')->with('success', 'Pregunta eliminada.');
    }
}