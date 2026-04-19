<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatTipoPrueba extends Model
{
    use HasFactory;

    protected $table = 'cat_tipos_prueba';
    public $timestamps = false;

    protected $fillable = ['nombre', 'requiere_biometria', 'activo'];
}