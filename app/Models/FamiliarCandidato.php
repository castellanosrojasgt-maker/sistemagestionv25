<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class FamiliarCandidato extends Model
{
    protected $table = 'familiares_candidato';
    protected $fillable = ['cita_id', 'parentesco', 'nombre_completo', 'edad', 'ocupacion', 'detalles_narrativos'];

    public function cita() {
        return $this->belongsTo(Cita::class);
    }
}