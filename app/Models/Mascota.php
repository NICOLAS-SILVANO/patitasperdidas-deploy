<?php

namespace App\Models;

use App\Enums\EdadMascota;
use App\Enums\EspecieMascota;
use App\Enums\EstadoMascota;
use App\Enums\SexoMascota;
use App\Enums\TamanoMascota;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mascota extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Nombre de la tabla
     */
    protected $table = 'mascotas';

    /**
     * Atributos asignables en masa
     */
    protected $fillable = [
        'usuario_id',
        'nombre',
        'especie',
        'raza',
        'color_primario',
        'color_secundario',
        'sexo',
        'edad',
        'tamanio',
        'peso_aproximado',
        'estado_actual',
        'tiene_collar',
        'descripcion_collar',
        'foto_principal',
    ];

    /**
     * Atributos que deben ser casteados
     */
    protected function casts(): array
    {
        return [
            'tiene_collar' => 'boolean',
            'especie' => EspecieMascota::class,
            'sexo' => SexoMascota::class,
            'edad' => EdadMascota::class,
            'tamanio' => TamanoMascota::class,
            'estado_actual' => EstadoMascota::class,
        ];
    }

    /**
     * Relación con Usuario (dueño)
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    /**
     * Relación con Reportes de Pérdida (historial)
     */
    public function reportesPerdidas(): HasMany
    {
        return $this->hasMany(ReportePerdida::class);
    }

    /**
     * Todas las fotos de la mascota, ordenadas
     */
    public function fotos(): HasMany
    {
        return $this->hasMany(FotoMascota::class)->orderBy('orden');
    }

    /**
     * Foto marcada como principal en la tabla fotos_mascotas
     */
    public function fotoPrincipal(): HasOne
    {
        return $this->hasOne(FotoMascota::class)->where('es_principal', true);
    }

    /**
     * Obtener el reporte activo actual (si existe)
     */
    public function reporteActivo(): ?ReportePerdida
    {
        return $this->reportesPerdidas()
            ->where('estado', 'activo')
            ->latest()
            ->first();
    }

    /**
     * Scope para mascotas perdidas actualmente
     */
    public function scopePerdidas($query)
    {
        return $query->where('estado_actual', EstadoMascota::Perdida);
    }

    /**
     * Scope para mascotas encontradas
     */
    public function scopeEncontradas($query)
    {
        return $query->where('estado_actual', EstadoMascota::Encontrada);
    }

    /**
     * Scope para mascotas en adopción
     */
    public function scopeEnAdopcion($query)
    {
        return $query->where('estado_actual', EstadoMascota::EnAdopcion);
    }

    /**
     * Verificar si la mascota está perdida actualmente
     */
    public function estaPerdida(): bool
    {
        return $this->estado_actual === EstadoMascota::Perdida;
    }

    /**
     * Verificar si fue encontrada
     */
    public function fueEncontrada(): bool
    {
        return $this->estado_actual === EstadoMascota::Encontrada;
    }

    /**
     * Verificar si está registrada (estado normal)
     */
    public function estaRegistrada(): bool
    {
        return $this->estado_actual === EstadoMascota::Registrada;
    }

    /**
     * Verificar si está en adopción
     */
    public function estaEnAdopcion(): bool
    {
        return $this->estado_actual === EstadoMascota::EnAdopcion;
    }

    /**
     * Marcar como perdida (al crear un reporte)
     */
    public function marcarComoPerdida(): void
    {
        $this->update(['estado_actual' => EstadoMascota::Perdida]);
    }

    /**
     * Marcar como encontrada (al recuperar la mascota)
     */
    public function marcarComoEncontrada(): void
    {
        $this->update(['estado_actual' => EstadoMascota::Encontrada]);
    }

    /**
     * Marcar como registrada (estado base)
     */
    public function marcarComoRegistrada(): void
    {
        $this->update(['estado_actual' => EstadoMascota::Registrada]);
    }

    /**
     * Marcar como en adopción
     */
    public function marcarComoEnAdopcion(): void
    {
        $this->update(['estado_actual' => EstadoMascota::EnAdopcion]);
    }

    /**
     * Marcar como adoptada
     */
    public function marcarComoAdoptada(): void
    {
        $this->update(['estado_actual' => EstadoMascota::Adoptada]);
    }

    /**
     * Obtener URL completa de la foto principal
     */
    public function getFotoUrlAttribute(): ?string
    {
        if ($this->foto_principal) {
            return asset('storage/'.$this->foto_principal);
        }

        return null;
    }

    /**
     * Obtener icono según tipo de mascota
     */
    public function getIconoTipoAttribute(): string
    {
        return match ($this->tipo) {
            'perro' => 'bi-paw',
            'gato' => 'bi-heart',
            default => 'bi-question-circle',
        };
    }
}
