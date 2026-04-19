<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

// 👉 1. IMPORTAR LOS NUEVOS MODELOS
use App\Models\FamiliarCandidato;
use App\Models\ExperienciaLaboral;

class Cita extends Model
{
    use HasFactory;

    /**
     * El nombre de la tabla asociada al modelo.
     */
    protected $table = 'citas';

    /**
     * Los atributos que son asignables masivamente.
     */
    protected $fillable = [
        'fecha_hora_programada',
        'empresa',
        'contacto_empresa',
        'notas_empresa',
        'evaluado_nombre',
        'evaluado_dni',
        'perfil_puesto',
        'tipo_proceso_id',
        'tipo_herramienta_id',
        'tipo_prueba_id',
        'tipo_entrevista_id',
        'tipo_evaluacion_id',
        'config_informe_id',
        'link_reunion',
        'observaciones',
        'estado_admin',
        'estado_actual',
        'asignado_a',
        'respuestas_json',
        'estructura_final_json',
        'biometria_foto_path',
        'biometria_huellas_path',
        'token_pre_entrevista',
        'hora_llegada',
        'hora_inicio_entrevista',
        'hora_fin_entrevista',
        'hora_inicio_tecnica',
        'hora_fin_tecnica',
        'hora_llamado_biometria',
        'hora_cierre',
    ];

    /**
     * Los atributos que deben ser convertidos (casts).
     */
    protected function casts(): array
    {
        return [
            'fecha_hora_programada' => 'datetime',
            'hora_llegada' => 'datetime',
            'hora_inicio_entrevista' => 'datetime',
            'hora_fin_entrevista' => 'datetime',
            'hora_inicio_tecnica' => 'datetime',
            'hora_fin_tecnica' => 'datetime',
            'hora_llamado_biometria' => 'datetime',
            'hora_cierre' => 'datetime',
            'respuestas_json' => 'array',
            'estructura_final_json' => 'array',
        ];
    }

    // ==========================================
    // RELACIONES
    // ==========================================

    // 👉 Relación con Familiares (Uno a Muchos)
    public function familiares()
    {
        return $this->hasMany(FamiliarCandidato::class);
    }

    // 👉 Relación con Experiencia Laboral (Uno a Muchos)
    public function experienciasLaborales()
    {
        return $this->hasMany(ExperienciaLaboral::class);
    }

    // Una cita pertenece a un usuario (poligrafista) asignado
    public function usuarioAsignado()
    {
        return $this->belongsTo(User::class, 'asignado_a');
    }

    // Una cita tiene un tipo de proceso
    public function tipoProceso()
    {
        return $this->belongsTo(CatTipoProceso::class, 'tipo_proceso_id');
    }

    // Una cita tiene un tipo de prueba
    public function tipoPrueba()
    {
        return $this->belongsTo(CatTipoPrueba::class, 'tipo_prueba_id');
    }
    
    // Una cita tiene un tipo de entrevista
    public function tipoEntrevista()
    {
        return $this->belongsTo(CatTipoEntrevista::class, 'tipo_entrevista_id');
    }

    // Una cita tiene un tipo de evaluación
    public function tipoEvaluacion()
    {
        return $this->belongsTo(CatTipoEvaluacion::class, 'tipo_evaluacion_id');
    }

    // Una cita tiene un formato de informe/configuración
    public function formatoInforme()
    {
        return $this->belongsTo(ConfigInforme::class, 'config_informe_id');
    }

    // Una cita tiene un registro de datos de entrevista
    public function datosEntrevista()
    {
        return $this->hasOne(DatosEntrevista::class);
    }

    // Una cita tiene muchos registros en el historial de estados
    public function historialEstados()
    {
        return $this->hasMany(HistorialEstado::class);
    }
    
    // Una cita tiene participantes
    public function participantes()
    {
        return $this->hasMany(CitaParticipante::class);
    }
}