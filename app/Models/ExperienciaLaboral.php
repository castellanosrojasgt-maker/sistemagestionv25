<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ExperienciaLaboral extends Model
{
    protected $table = 'experiencia_laboral';
    protected $fillable = ['cita_id', 'empresa', 'puesto', 'fecha_inicio', 'fecha_fin', 'salario', 'motivo_retiro_narrativo'];
    
    protected function casts(): array {
        return [
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
            'salario' => 'decimal:2',
        ];
    }

    public function cita() {
        return $this->belongsTo(Cita::class);
    }
}