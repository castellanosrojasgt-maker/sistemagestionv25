<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpcionCampo extends Model
{
    use HasFactory;

    protected $table = 'opciones_campo';

    protected $fillable = [
        'campo_id',
        'valor',
        'etiqueta',
        'orden',
    ];

    protected $casts = [
        'orden' => 'integer',
    ];

    // Relación con campo
    public function campo()
    {
        return $this->belongsTo(CampoPlantilla::class, 'campo_id');
    }
}