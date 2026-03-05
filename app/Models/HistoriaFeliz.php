<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class HistoriaFeliz extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'historias_felices';

    protected $fillable = [
        'autor_id',
        'mascota_id',
        'adopcion_id',
        'reporte_id',
        'titulo',
        'contenido',
        'foto_portada',
        'fotos',
        'estado_revision',
        'publicada_en',
        'revisado_por',
        'motivo_rechazo',
    ];

    protected function casts(): array
    {
        return [
            'fotos' => 'array',
            'publicada_en' => 'datetime',
        ];
    }

    public function autor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'autor_id');
    }

    public function mascota(): BelongsTo
    {
        return $this->belongsTo(Mascota::class, 'mascota_id');
    }

    public function adopcion(): BelongsTo
    {
        return $this->belongsTo(Adopcion::class, 'adopcion_id');
    }

    public function reporte(): BelongsTo
    {
        return $this->belongsTo(ReportePerdida::class, 'reporte_id');
    }

    public function revisadoPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'revisado_por');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(LikeHistoria::class, 'historia_id');
    }

    public function totalLikes(): int
    {
        return $this->likes()->count();
    }

    public function scopeAprobadas($query)
    {
        return $query->where('estado_revision', 'aprobada');
    }

    public function estaAprobada(): bool
    {
        return $this->estado_revision === 'aprobada';
    }

    public function tienelikeDeUsuario(int $usuarioId): bool
    {
        return $this->likes()->where('usuario_id', $usuarioId)->exists();
    }
}
