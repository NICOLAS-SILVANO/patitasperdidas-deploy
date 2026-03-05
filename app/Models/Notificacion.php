<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notificacion extends Model
{
    use HasFactory;

    protected $table = 'notificaciones';

    protected $fillable = [
        'usuario_id',
        'tipo',
        'titulo',
        'mensaje',
        'datos',
        'leida',
        'leida_en',
    ];

    protected function casts(): array
    {
        return [
            'datos' => 'array',
            'leida' => 'boolean',
            'leida_en' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function marcarComoLeida(): void
    {
        if (! $this->leida) {
            $this->update([
                'leida' => true,
                'leida_en' => now(),
            ]);
        }
    }

    public function scopeNoLeidas($query)
    {
        return $query->where('leida', false);
    }

    public static function enviarA(int $usuarioId, string $tipo, string $titulo, string $mensaje, array $datos = []): self
    {
        return self::create([
            'usuario_id' => $usuarioId,
            'tipo' => $tipo,
            'titulo' => $titulo,
            'mensaje' => $mensaje,
            'datos' => $datos,
        ]);
    }
}
