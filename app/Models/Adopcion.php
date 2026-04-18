<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Adopcion extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'adopciones';

    protected $fillable = [
        'mascota_id',
        'ofrecida_por',
        'usuario_id',
        'estado',
        'motivo',
        'descripcion',
        'convive_ninos',
        'convive_mascotas',
        'nivel_actividad',
        'ambiente_ideal',
        'requiere_patio',
        'requiere_experiencia',
        'requisitos_adoptante',
        'fotos_adicionales',
        'adoptado_por',
        'fecha_entrega',
        'notas_entrega',
    ];

    protected function casts(): array
    {
        return [
            'convive_ninos' => 'boolean',
            'convive_mascotas' => 'boolean',
            'requiere_patio' => 'boolean',
            'requiere_experiencia' => 'boolean',
            'fotos_adicionales' => 'array',
            'fecha_entrega' => 'date',
        ];
    }

    public function mascota(): BelongsTo
    {
        return $this->belongsTo(Mascota::class, 'mascota_id');
    }

    public function ofrecidaPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'ofrecida_por');
    }

    public function adoptadoPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'adoptado_por');
    }

    public function solicitudes(): HasMany
    {
        return $this->hasMany(SolicitudAdopcion::class, 'adopcion_id');
    }

    public function scopeDisponibles($query)
    {
        return $query->where('estado', 'disponible');
    }

    public function scopeEnProceso($query)
    {
        return $query->where('estado', 'en_proceso');
    }
}
