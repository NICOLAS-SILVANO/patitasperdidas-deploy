<?php

namespace App\Models;

use App\Enums\BusinessType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PerfilComercial extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * La tabla asociada con el modelo.
     *
     * @var string
     */
    protected $table = 'perfiles_comerciales';

    /**
     * Los atributos que son asignables en masa.
     *
     * @var list<string>
     */
    protected $fillable = [
        'usuario_id',
        'nombre_negocio',
        'tipo_negocio',
        'descripcion',
        'eslogan',
        'rfc',
        'telefono_negocio',
        'correo_negocio',
        'whatsapp',
        'sitio_web',
        'facebook_negocio',
        'instagram_negocio',
        'logo',
        'banner',
        'ubicacion_id',
        'horarios',
        'estado',
        'verificado',
        'verificado_en',
        'verificado_por',
    ];

    /**
     * Los atributos que deberían ser casteados.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tipo_negocio' => BusinessType::class,
            'horarios' => 'array',
            'verificado' => 'boolean',
            'verificado_en' => 'datetime',
        ];
    }

    /**
     * Relación: El perfil comercial pertenece a un usuario.
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    /**
     * Relación: La ubicación del negocio.
     */
    public function ubicacion(): BelongsTo
    {
        return $this->belongsTo(Ubicacion::class, 'ubicacion_id');
    }

    /**
     * Relación: El perfil fue verificado por un administrador.
     */
    public function verificador(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'verificado_por');
    }

    /**
     * Verificar el perfil comercial.
     */
    public function verificar(int $adminId): void
    {
        $this->update([
            'verificado' => true,
            'verificado_en' => now(),
            'verificado_por' => $adminId,
        ]);
    }

    /**
     * Rechazar la verificación del perfil.
     */
    public function rechazarVerificacion(): void
    {
        $this->update([
            'verificado' => false,
            'verificado_en' => null,
            'verificado_por' => null,
        ]);
    }

    /**
     * Scope para filtrar solo perfiles verificados.
     */
    public function scopeVerificados($query)
    {
        return $query->where('verificado', true);
    }

    /**
     * Scope para filtrar por tipo de negocio.
     */
    public function scopeTipoNegocio($query, BusinessType $tipo)
    {
        return $query->where('tipo_negocio', $tipo);
    }

    /**
     * Obtener la URL completa del logo.
     */
    public function getLogoUrlAttribute(): ?string
    {
        if ($this->logo) {
            return asset('storage/'.$this->logo);
        }

        return null;
    }

    /**
     * Obtener el horario de un día específico.
     */
    public function horarioDia(string $dia): ?string
    {
        return $this->horarios_atencion[$dia] ?? null;
    }

    /**
     * Verificar si está abierto hoy.
     */
    public function estaAbiertoHoy(): bool
    {
        $dia = strtolower(now()->locale('es')->dayName);
        $horario = $this->horarioDia($dia);

        return $horario !== null && $horario !== 'cerrado';
    }

    // ── Relaciones comerciales ────────────────────────────────────────────

    public function suscripciones(): HasMany
    {
        return $this->hasMany(Suscripcion::class, 'perfil_comercial_id');
    }

    public function suscripcionActiva(): ?Suscripcion
    {
        return $this->suscripciones()
            ->where('estado', 'activa')
            ->where('periodo_fin', '>=', today())
            ->latest('periodo_fin')
            ->first();
    }

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'perfil_comercial_id');
    }

    public function servicios(): HasMany
    {
        return $this->hasMany(Servicio::class, 'perfil_comercial_id');
    }

    public function estaActivo(): bool
    {
        return $this->estado === 'activo' && $this->verificado;
    }
}
