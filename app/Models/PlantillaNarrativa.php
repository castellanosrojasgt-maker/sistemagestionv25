<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlantillaNarrativa extends Model
{
    use HasFactory;

    // Nombre explícito de tu tabla existente
    protected $table = 'plantillas_narrativa';

    // Campos llenables (Actualizado con las nuevas columnas)
    protected $fillable = [
        'campo_json_key',
        'titulo_pregunta',      // 👈 La pregunta que ve el humano
        'titulo_informe',       // 👈 El encabezado en el PDF
        'plantilla_tipo',       // Ej: MEDICA, FAMILIAR, VULNERABILIDAD
        'texto_si',             // Narrativa si responde SI
        'texto_no',             // Narrativa si responde NO
        'es_riesgo_critico',    // Booleano para alertas
        'orden_impresion',      // Entero para ordenar
        'activo',               // Booleano para mostrar/ocultar
        'visible_pre_entrevista', // 👈 NUEVO: Control de visibilidad en web
        'formatos_aplicables'   // 👈 Texto o JSON: 'PRE_EMPLEO,RUTINA'
    ];

    // Casts para conversión automática de tipos
    protected function casts(): array
    {
        return [
            'es_riesgo_critico' => 'boolean',
            'activo' => 'boolean',
            'visible_pre_entrevista' => 'boolean', // 👈 NUEVO
            'orden_impresion' => 'integer',
            // Si decides usar JSON para formatos_aplicables en lugar de texto plano, descomenta esto:
            // 'formatos_aplicables' => 'array',
        ];
    }
    
    // Scope para filtrar por tipo fácilmente
    public function scopeTipo($query, $tipo)
    {
        return $query->where('plantilla_tipo', $tipo);
    }

    // Scope para filtrar por formato (útil para cargar solo preguntas de Pre-Empleo, etc.)
    public function scopeParaFormato($query, $claveFormato)
    {
        // Asumiendo que formatos_aplicables es un texto separado por comas: 'PRE_EMPLEO,RUTINA'
        return $query->where(function($q) use ($claveFormato) {
            $q->whereRaw("FIND_IN_SET(?, formatos_aplicables)", [$claveFormato])
              ->orWhereNull('formatos_aplicables'); // Si es null, asumimos que es para todos
        });
    }

    // Scope para excluir preguntas de SOLO_ENTREVISTA (para pre-entrevista web)
    public function scopeParaPreEntrevista($query)
    {
        return $query->where('plantilla_tipo', '!=', 'SOLO_ENTREVISTA')
                     ->where('plantilla_tipo', '!=', 'VALIDACION_DIA')
                     ->where('plantilla_tipo', '!=', 'ESTADO_ACTUAL');
    }

    // Scope para filtrar preguntas visibles para el candidato (pre-entrevista web)
    public function scopeVisiblesParaCandidato($query)
    {
        return $query->where('visible_pre_entrevista', true)
                     ->where('activo', true)
                     ->whereNotIn('plantilla_tipo', ['SOLO_ENTREVISTA', 'VALIDACION_DIA', 'ESTADO_ACTUAL', 'RELEVANTES']);
    }

    // Scope para cargar TODAS las preguntas (para el poligrafista)
    public function scopeParaEntrevistaPresencial($query)
    {
        return $query->where('activo', true);
    }

    // Agregar esto al modelo PlantillaNarrativa
    public function formatos()
    {
        return $this->belongsToMany(ConfigInforme::class, 'detalle_config_informe', 'plantilla_narrativa_id', 'config_informe_id');
    }
}