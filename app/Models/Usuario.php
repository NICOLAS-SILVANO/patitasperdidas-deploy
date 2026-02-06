<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * La tabla asociada con el modelo.
     *
     * @var string
     */
    protected $table = 'usuarios';

    /**
     * La clave primaria asociada con la tabla.
     *
     * @var string
     */
    protected $primaryKey = 'id_usuario';

    /**
     * Los atributos que deberían usarse para timestamps.
     *
     * @var array
     */
    const CREATED_AT = 'fecha_registro';

    const UPDATED_AT = 'fecha_actualizacion';

    const DELETED_AT = 'eliminado_en';

    /**
     * Los atributos que son asignables en masa.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nombres',
        'apellidos',
        'telefono',
        'correo_electronico',
        'contrasena',
        'id_google',
        'id_facebook',
        'tipo_usuario',
        'biografia',
        'foto_perfil',
        'avatar_url',
        'razon_suspension',
    ];

    /**
     * Los atributos que deberían ocultarse para la serialización.
     *
     * @var list<string>
     */
    protected $hidden = [
        'contrasena',
        'remember_token',
    ];

    /**
     * Obtener la contraseña para el usuario.
     *
     * @return string
     */
    public function getAuthPassword()
    {
        return $this->contrasena;
    }

    /**
     * Obtener los atributos que deberían ser casteados.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'correo_verificado_en' => 'datetime',
            'contrasena' => 'hashed',
            'fecha_registro' => 'datetime',
            'fecha_actualizacion' => 'datetime',
            'suspendido_en' => 'datetime',
        ];
    }

    /**
     * Verificar si la cuenta del usuario está suspendida.
     */
    public function estaSuspendido(): bool
    {
        return $this->suspendido_en !== null;
    }

    /**
     * Suspender la cuenta del usuario.
     */
    public function suspender(?string $razon = null): void
    {
        $this->update([
            'suspendido_en' => now(),
            'razon_suspension' => $razon,
        ]);
    }

    /**
     * Reactivar la cuenta del usuario.
     */
    public function reactivar(): void
    {
        $this->update([
            'suspendido_en' => null,
            'razon_suspension' => null,
        ]);
    }

    /**
     * Verificar si el usuario es administrador.
     */
    public function esAdministrador(): bool
    {
        return $this->tipo_usuario === 'administrador';
    }

    /**
     * Verificar si el usuario es comercial.
     */
    public function esComercial(): bool
    {
        return $this->tipo_usuario === 'comercial';
    }

    /**
     * Verificar si el usuario es normal.
     */
    public function esNormal(): bool
    {
        return $this->tipo_usuario === 'normal';
    }

    /**
     * Obtener el atributo nombre (para compatibilidad).
     *
     * @return string
     */
    public function getNameAttribute()
    {
        return $this->nombres.' '.$this->apellidos;
    }

    /**
     * Obtener el atributo email (para compatibilidad).
     *
     * @return string
     */
    public function getEmailAttribute()
    {
        return $this->correo_electronico;
    }
}
