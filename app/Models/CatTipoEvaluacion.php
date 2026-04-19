<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatTipoEvaluacion extends Model
{
    use HasFactory;

    protected $table = 'cat_tipos_evaluacion';
    public $timestamps = false;

    protected $fillable = ['nombre', 'cuenta_para_asignacion', 'activo'];
}