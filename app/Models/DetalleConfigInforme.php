<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleConfigInforme extends Model
{
    use HasFactory;

    protected $table = 'detalle_config_informe';

    protected $fillable = [
        'config_informe_id',
        'plantilla_narrativa_id',
        'orden_seccion',
        'activo'
    ];

    public function config()
    {
        return $this->belongsTo(ConfigInforme::class, 'config_informe_id');
    }

    public function plantilla()
    {
        return $this->belongsTo(PlantillaNarrativa::class, 'plantilla_narrativa_id');
    }
}