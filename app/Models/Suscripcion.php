<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Suscripcion extends Model
{
    use HasFactory;

    protected $table = 'suscripciones';

    protected $fillable = [
        'perfil_comercial_id',
        'pago_id',
        'monto',
        'periodo_inicio',
        'periodo_fin',
        'estado',
        'renovacion_auto',
        'cancelada_en',
    ];

    protected function casts(): array
    {
        return [
            'monto' => 'decimal:2',
            'periodo_inicio' => 'date',
            'periodo_fin' => 'date',
            'renovacion_auto' => 'boolean',
            'cancelada_en' => 'datetime',
        ];
    }

    public function perfilComercial(): BelongsTo
    {
        return $this->belongsTo(PerfilComercial::class, 'perfil_comercial_id');
    }

    public function pago(): BelongsTo
    {
        return $this->belongsTo(Pago::class, 'pago_id');
    }

    public function estaActiva(): bool
    {
        return $this->estado === 'activa' && $this->periodo_fin->isFuture();
    }

    public function diasRestantes(): int
    {
        return max(0, now()->diffInDays($this->periodo_fin, false));
    }

    public function scopeActivas($query)
    {
        return $query->where('estado', 'activa');
    }

    public function scopeVencidas($query)
    {
        return $query->where('estado', 'activa')->where('periodo_fin', '<', now());
    }
}
