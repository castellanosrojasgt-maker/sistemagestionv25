<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// 1. Definimos la tabla correcta y los campos llenables
#[Fillable(['nombre', 'email', 'password_hash', 'rol', 'activo', 'estado_actual', 'especialidad_id'])]
#[Hidden(['password_hash', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * El nombre de la tabla asociada al modelo.
     * Tu BD usa 'usuarios' en vez de 'users'.
     */
    protected $table = 'usuarios';

    /**
     * El campo de clave primaria.
     */
    protected $primaryKey = 'id';

    /**
     * Indicar si la tabla tiene marcas de tiempo automáticas.
     * (Tu tabla tiene created_at y updated_at, así que es true).
     */
    public $timestamps = true;

    /**
     * Los atributos que deberían ser transformados.
     * Aquí le decimos que password_hash es el que está encriptado.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            // Tu campo es password_hash, no password
            'password_hash' => 'hashed', 
            'activo' => 'boolean',
        ];
    }

    /**
     * Obtener el nombre del campo de contraseña para autenticación.
     * Laravel busca 'password' por defecto, nosotros usamos 'password_hash'.
     */
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    /**
     * Opcional: Si quieres que el email sea el usuario para login, está bien.
     * Si usas otro campo (ej. 'email' está bien), no hace falta cambiar nada más.
     */
}