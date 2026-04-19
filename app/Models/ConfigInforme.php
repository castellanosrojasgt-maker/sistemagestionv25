<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfigInforme extends Model
{
    protected $table = 'config_informes';

    protected $fillable = ['nombre_plantilla', 'clave_formato', 'activo'];

    // Relación: Un formato tiene muchos detalles (preguntas seleccionadas)
    public function detalles()
    {
        return $this->hasMany(DetalleConfigInforme::class)->orderBy('orden_seccion');
    }

    // Relación: Obtener las preguntas directamente a través del detalle
    public function plantillas()
    {
        return $this->belongsToMany(PlantillaNarrativa::class, 'detalle_config_informe', 'config_informe_id', 'plantilla_narrativa_id')
                    ->withPivot('orden_seccion', 'activo')
                    ->wherePivot('activo', 1)
                    ->orderBy('detalle_config_informe.orden_seccion');
    }
}