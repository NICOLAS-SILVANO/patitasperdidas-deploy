<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pago extends Model
{
    use HasFactory;

    protected $table = 'pagos';

    protected $fillable = [
        'usuario_id',
        'concepto',
        'referencia_id',
        'referencia_tipo',
        'monto',
        'moneda',
        'metodo_pago',
        'estado',
        'stripe_payment_intent',
        'stripe_charge_id',
        'metadatos',
        'procesado_en',
    ];

    protected function casts(): array
    {
        return [
            'monto' => 'decimal:2',
            'metadatos' => 'array',
            'procesado_en' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function referencia()
    {
        return $this->morphTo('referencia');
    }

    public function scopeCompletados($query)
    {
        return $query->where('estado', 'completado');
    }

    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function estaCompletado(): bool
    {
        return $this->estado === 'completado';
    }
}
