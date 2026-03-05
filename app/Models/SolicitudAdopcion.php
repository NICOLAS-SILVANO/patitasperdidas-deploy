<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SolicitudAdopcion extends Model
{
    use HasFactory;

    protected $table = 'solicitudes_adopcion';

    protected $fillable = [
        'adopcion_id',
        'solicitante_id',
        'estado',
        'tipo_vivienda',
        'tiene_patio',
        'otras_mascotas',
        'desc_otras_mascotas',
        'hay_ninos',
        'edades_ninos',
        'horas_solo_dia',
        'experiencia_previa',
        'razon_adopcion',
        'compromisos',
        'respuesta_duenio',
        'respondido_en',
    ];

    protected function casts(): array
    {
        return [
            'tiene_patio' => 'boolean',
            'otras_mascotas' => 'boolean',
            'hay_ninos' => 'boolean',
            'horas_solo_dia' => 'decimal:1',
            'respondido_en' => 'datetime',
        ];
    }

    public function adopcion(): BelongsTo
    {
        return $this->belongsTo(Adopcion::class, 'adopcion_id');
    }

    public function solicitante(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'solicitante_id');
    }

    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopeAprobadas($query)
    {
        return $query->where('estado', 'aprobada');
    }
}
