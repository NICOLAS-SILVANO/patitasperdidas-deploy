<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Servicio extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'servicios';

    protected $fillable = [
        'perfil_comercial_id',
        'categoria_id',
        'nombre',
        'descripcion',
        'precio_desde',
        'precio_hasta',
        'duracion_minutos',
        'modalidad',
        'imagenes',
        'estado',
        'destacado',
    ];

    protected function casts(): array
    {
        return [
            'precio_desde' => 'decimal:2',
            'precio_hasta' => 'decimal:2',
            'duracion_minutos' => 'integer',
            'imagenes' => 'array',
            'destacado' => 'boolean',
        ];
    }

    public function perfilComercial(): BelongsTo
    {
        return $this->belongsTo(PerfilComercial::class, 'perfil_comercial_id');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }
}
