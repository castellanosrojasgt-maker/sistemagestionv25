<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AreaPlantilla extends Model
{
    use HasFactory;

    protected $table = 'areas_plantilla';

    protected $fillable = [
        'plantilla_id',
        'nombre',
        'columna_bd',
        'es_repetible',
        'orden',
    ];

    protected $casts = [
        'es_repetible' => 'boolean',
        'orden' => 'integer',
    ];

    // Relación con plantilla
    public function plantilla()
    {
        return $this->belongsTo(Plantilla::class);
    }

    // Relación con campos
    public function campos()
    {
        return $this->hasMany(CampoPlantilla::class)->orderBy('id');
    }
}