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
        'tipo',
        'monto',
        'moneda',
        'metodo_pago',
        'referencia_externa',
        'proveedor_pago',
        'respuesta_proveedor',
        'estado',
        'completado_en',
        'ip_pago',
    ];

    protected function casts(): array
    {
        return [
            'monto' => 'decimal:2',
            'respuesta_proveedor' => 'array',
            'completado_en' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function suscripcion()
    {
        return $this->hasOne(Suscripcion::class, 'pago_id');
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
