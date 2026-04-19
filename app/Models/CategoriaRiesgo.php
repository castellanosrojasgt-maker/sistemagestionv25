<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaRiesgo extends Model
{
    use HasFactory;

    // 👇 ESTO ES LO MÁS IMPORTANTE: Definir el nombre exacto de la tabla
    protected $table = 'categorias_riesgo';

    // Campos que se pueden llenar masivamente
    protected $fillable = [
        'nombre',
        'descripcion_conclusion',
        'color_etiqueta',
        'activo'
    ];

    // Si tu tabla NO tiene created_at y updated_at, pon esto en false. 
    // Si la migración los creó (por defecto sí), déjalo en true o borra esta línea.
    public $timestamps = true; 
}