<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampoPlantilla extends Model
{
    use HasFactory;

    protected $table = 'campos_plantilla';

    protected $fillable = [
        'area_id',
        'nombre_campo',
        'tipo_campo',
        'obligatorio',
        'opciones_json',
    ];

    protected $casts = [
        'obligatorio' => 'boolean',
        'opciones_json' => 'array',
    ];

    // Relación con área
    public function area()
    {
        return $this->belongsTo(AreaPlantilla::class, 'area_id');
    }

    // Relación con opciones
    public function opciones()
    {
        return $this->hasMany(OpcionCampo::class, 'campo_id')->orderBy('orden');
    }
}