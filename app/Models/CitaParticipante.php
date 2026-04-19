<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CitaParticipante extends Model
{
    protected $table = 'cita_participantes';
    public $timestamps = true; // Esta tabla sí suele tener fechas, revísalo en tu BD. Si no, pon false.
    
    protected $fillable = ['cita_id', 'usuario_id', 'rol_ejecutado'];

    public function usuario() {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}