<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donacion extends Model
{
    use HasFactory;

    protected $table = 'donaciones';

    protected $fillable = [
        'donante_id',
        'monto',
        'moneda',
        'metodo_pago',
        'stripe_payment_intent',
        'mensaje',
        'anonima',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'monto' => 'decimal:2',
            'anonima' => 'boolean',
        ];
    }

    public function donante(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'donante_id');
    }

    public function scopeCompletadas($query)
    {
        return $query->where('estado', 'completada');
    }

    public function getNombreDonante(): string
    {
        if ($this->anonima) {
            return 'Donante anónimo';
        }

        return $this->donante?->nombres ?? 'Desconocido';
    }
}
