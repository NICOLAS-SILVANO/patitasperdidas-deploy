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
        'usuario_id',
        'plan',
        'estado',
        'precio_mensual',
        'fecha_inicio',
        'fecha_fin',
        'stripe_subscription_id',
        'cancelada_en',
        'motivo_cancelacion',
    ];

    protected function casts(): array
    {
        return [
            'precio_mensual' => 'decimal:2',
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
            'cancelada_en' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function estaActiva(): bool
    {
        return $this->estado === 'activa' &&
            ($this->fecha_fin === null || $this->fecha_fin->isFuture());
    }

    public function scopeActivas($query)
    {
        return $query->where('estado', 'activa');
    }
}
