<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mensaje extends Model
{
    use HasFactory;

    protected $table = 'mensajes';

    protected $fillable = [
        'remitente_id',
        'destinatario_id',
        'reporte_id',
        'contenido',
        'leido',
        'leido_en',
    ];

    protected $hidden = [
        'contenido',
    ];

    protected function casts(): array
    {
        return [
            'leido' => 'boolean',
            'leido_en' => 'datetime',
        ];
    }

    public function remitente(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'remitente_id');
    }

    public function destinatario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'destinatario_id');
    }

    public function reporte(): BelongsTo
    {
        return $this->belongsTo(ReportePerdida::class, 'reporte_id');
    }

    public function marcarComoLeido(): void
    {
        if (! $this->leido) {
            $this->update([
                'leido' => true,
                'leido_en' => now(),
            ]);
        }
    }

    public function scopeNoLeidos($query)
    {
        return $query->where('leido', false);
    }
}
