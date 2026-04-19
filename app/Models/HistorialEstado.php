<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistorialEstado extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'historial_estados';

    // IMPORTANTE: Tu tabla NO tiene created_at/updated_at, usa fecha_hora.
    // Debemos desactivar los timestamps automáticos de Laravel.
    public $timestamps = false;

    // Indicamos cuál es la columna de fecha personalizada si la usamos para ordenar
    const CREATED_AT = 'fecha_hora';
    const UPDATED_AT = null;

    // Campos llenables
    protected $fillable = [
        'cita_id',
        'estado_anterior',
        'estado_nuevo',
        'usuario_id',
        'ip_origen',
        'fecha_hora',
    ];

    // Relación con Cita
    public function cita()
    {
        return $this->belongsTo(Cita::class);
    }

    // Relación con Usuario
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}