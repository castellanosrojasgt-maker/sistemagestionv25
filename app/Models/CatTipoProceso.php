<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatTipoProceso extends Model
{
    use HasFactory;

    protected $table = 'cat_tipos_proceso';
    public $timestamps = true; // Tu tabla tiene created_at

    protected $fillable = [
        'nombre',
        'ponderacion',
        'duracion_estimada_min', // Importante agregarlo aquí
        'activo',
    ];

    // Cast para asegurar que sea entero
    protected $casts = [
        'duracion_estimada_min' => 'integer',
        'activo' => 'boolean',
        'ponderacion' => 'decimal:2',
    ];
}