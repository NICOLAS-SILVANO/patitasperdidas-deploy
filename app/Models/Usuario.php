<?php

namespace App\Models;

use App\Enums\AuthProvider;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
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
        'correo_verificado',
        'token_verificacion',
        'token_verificacion_exp',
        'id_google',
        'id_facebook',
        'proveedor',
        'proveedor_id',
        'proveedor_token',
        'rol',
        'estado',
        'ubicacion_id',
        'biografia',
        'foto_perfil',
        'avatar_url',
        'razon_suspension',
        'suspendido_por',
        'eliminado_por',
        'terminos_aceptados',
        'terminos_aceptados_en',
        'ultimo_acceso',
    ];

    /**
     * Los atributos que deberían ocultarse para la serialización.
     *
     * @var list<string>
     */
    protected $hidden = [
        'contrasena',
        'remember_token',
        'token_verificacion',
    ];

    /**
     * Obtener la contraseña para el usuario.
     * Retorna cadena vacía para usuarios OAuth (no tienen contraseña local).
     */
    public function getAuthPassword(): string
    {
        return $this->contrasena ?? '';
    }

    /**
     * Obtener los atributos que deberían ser casteados.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'contrasena' => 'hashed',
            'correo_verificado' => 'boolean',
            'token_verificacion_exp' => 'datetime',
            'suspendido_en' => 'datetime',
            'eliminado_en' => 'datetime',
            'terminos_aceptados' => 'boolean',
            'terminos_aceptados_en' => 'datetime',
            'ultimo_acceso' => 'datetime',
            'proveedor' => AuthProvider::class,
            'estado' => UserStatus::class,
            'rol' => UserRole::class,
        ];
    }

    /**
     * Relación: Un usuario puede tener un perfil comercial.
     */
    public function perfilComercial(): HasOne
    {
        return $this->hasOne(PerfilComercial::class, 'usuario_id');
    }

    /**
     * Relación: Un usuario puede tener muchas mascotas registradas.
     */
    public function mascotas(): HasMany
    {
        return $this->hasMany(Mascota::class, 'usuario_id');
    }

    /**
     * Relación: Un usuario puede crear muchos reportes de pérdida.
     */
    public function reportesPerdidas(): HasMany
    {
        return $this->hasMany(ReportePerdida::class, 'reportado_por');
    }

    /**
     * Relación: Un usuario puede reportar muchos avistamientos.
     */
    public function avistamientos(): HasMany
    {
        return $this->hasMany(Avistamiento::class, 'reportado_por');
    }

    /**
     * Relación: Notificaciones del usuario.
     */
    public function notificaciones(): HasMany
    {
        return $this->hasMany(Notificacion::class, 'usuario_id');
    }

    /**
     * Relación: Mensajes enviados en el chat global.
     */
    public function mensajes(): HasMany
    {
        return $this->hasMany(Mensaje::class, 'remitente_id');
    }

    /**
     * Relación: Historias felices publicadas por el usuario.
     */
    public function historiasAutor(): HasMany
    {
        return $this->hasMany(HistoriaFeliz::class, 'autor_id');
    }

    /**
     * Relación: Adopciones publicadas por el usuario.
     */
    public function adopcionesOfrecidas(): HasMany
    {
        return $this->hasMany(Adopcion::class, 'ofrecida_por');
    }

    /**
     * Relación: Solicitudes de adopción enviadas por el usuario.
     */
    public function solicitudesAdopcion(): HasMany
    {
        return $this->hasMany(SolicitudAdopcion::class, 'solicitante_id');
    }

    /**
     * Notificaciones no leídas del usuario.
     */
    public function notificacionesNoLeidas(): HasMany
    {
        return $this->notificaciones()->where('leida', false);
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
     *
     * @param  int|null  $suspendidoPorId  ID de quien suspende (propio usuario o admin)
     */
    public function suspender(?string $razon = null, ?int $suspendidoPorId = null): void
    {
        $this->update([
            'estado' => UserStatus::Suspendido,
            'suspendido_en' => now(),
            'razon_suspension' => $razon,
            'suspendido_por' => $suspendidoPorId,
        ]);
    }

    /**
     * Reactivar la cuenta del usuario.
     */
    public function reactivar(): void
    {
        $this->update([
            'estado' => UserStatus::Activo,
            'suspendido_en' => null,
            'razon_suspension' => null,
        ]);
    }

    /**
     * Marcar cuenta como eliminada (estado + soft delete).
     */
    public function marcarEliminada(?int $eliminadoPorId = null): void
    {
        $this->update([
            'estado' => UserStatus::Eliminado,
            'eliminado_por' => $eliminadoPorId,
        ]);
        $this->delete();
    }

    /**
     * Verificar si el usuario es administrador.
     */
    public function esAdministrador(): bool
    {
        return $this->rol === UserRole::Admin || $this->rol === UserRole::SuperAdmin;
    }

    /**
     * Verificar si el usuario es comercial.
     */
    public function esComercial(): bool
    {
        return $this->rol === UserRole::SocioComercial;
    }

    /**
     * Verificar si el usuario es super admin.
     */
    public function esSuperAdmin(): bool
    {
        return $this->rol === UserRole::SuperAdmin;
    }

    /**
     * Verificar si el usuario está activo.
     */
    public function estaActivo(): bool
    {
        return $this->estado === UserStatus::Activo;
    }

    /**
     * Verificar si el usuario inició sesión con OAuth.
     */
    public function usaOAuth(): bool
    {
        return $this->proveedor !== null && $this->proveedor->esOAuth();
    }

    /**
     * Actualizar el timestamp de último acceso.
     */
    public function actualizarUltimoAcceso(): void
    {
        $this->update(['ultimo_acceso' => now()]);
    }

    /**
     * Actualizar a usuario comercial.
     */
    public function convertirAComercial(): void
    {
        $this->update(['rol' => UserRole::SocioComercial]);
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

    /**
     * Overrideamos el envío del email de reset para usar nuestra
     * plantilla personalizada con el diseño de la plataforma.
     */
    public function sendPasswordResetNotification($token)
    {
        \Illuminate\Support\Facades\Mail::to($this->correo_electronico)
            ->queue(new \App\Mail\RecuperarContrasenaMail($this, $token));
    }
}
