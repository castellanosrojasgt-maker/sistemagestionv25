<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DatosEntrevista extends Model
{
    protected $table = 'datos_entrevistas';

    protected $fillable = [
        'cita_id',
        'respuestas_formulario',
        'autosave_data',
        'evaluado_nombre',
        'evaluado_dni',
        'direccion',
        'telefono',
        'datos_personales',
        'familiares',
        'academicos',
        'experiencia_laboral',
        'deudas',
        'autosave_datos_personales',
        'autosave_familiares',
        'autosave_academicos',
        'autosave_experiencia_laboral',
        'autosave_deudas',
    ];

    // Indicar a Laravel que los campos JSON se conviertan automáticamente a array
    protected $casts = [
        'respuestas_formulario' => 'array',
        'autosave_data' => 'array',
        'datos_personales' => 'encrypted:array',
        'familiares' => 'encrypted:array',
        'academicos' => 'encrypted:array',
        'experiencia_laboral' => 'encrypted:array',
        'deudas' => 'encrypted:array',
        'autosave_datos_personales' => 'encrypted:array',
        'autosave_familiares' => 'encrypted:array',
        'autosave_academicos' => 'encrypted:array',
        'autosave_experiencia_laboral' => 'encrypted:array',
        'autosave_deudas' => 'encrypted:array',
    ];

    // Relación inversa: Una entrevista pertenece a una cita
    public function cita()
    {
        return $this->belongsTo(Cita::class);
    }

    // Accessors para obtener datos estructurados del JSON
    public function getFamiliaresAttribute()
    {
        return $this->familiares ?? [];
    }

    public function getAcademicosAttribute()
    {
        return $this->academicos ?? [];
    }

    public function getDeudasAttribute()
    {
        return $this->deudas ?? [];
    }

    public function getExperienciasAttribute()
    {
        return $this->experiencia_laboral ?? [];
    }

    public function getDatosPersonalesAttribute()
    {
        $datos = $this->datos_personales ?? [];
        return [
            'nombre' => $datos['nombre'] ?? $this->evaluado_nombre,
            'dni' => $datos['dni'] ?? $this->evaluado_dni,
            'direccion' => $datos['direccion'] ?? $this->direccion,
            'telefono' => $datos['telefono'] ?? $this->telefono,
            'fecha_nacimiento' => $datos['fecha_nacimiento'] ?? null,
            'lugar_nacimiento' => $datos['lugar_nacimiento'] ?? null,
            'estado_civil' => $datos['estado_civil'] ?? null,
            'nacionalidad' => $datos['nacionalidad'] ?? null,
        ];
    }
}
