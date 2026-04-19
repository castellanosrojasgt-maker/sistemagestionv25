<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatTipoEntrevista extends Model
{
    use HasFactory;

    protected $table = 'cat_tipos_entrevista';
    public $timestamps = false;

    protected $fillable = ['nombre', 'activo'];
}