<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatEspecialidad extends Model
{
    use HasFactory;

    protected $table = 'cat_especialidades';
    public $timestamps = false;

    protected $fillable = ['nombre', 'descripcion', 'activo'];
}