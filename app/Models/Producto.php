<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Producto extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'productos';

    protected $fillable = [
        'perfil_comercial_id',
        'categoria_id',
        'nombre',
        'descripcion',
        'precio',
        'precio_oferta',
        'stock',
        'unidad',
        'imagenes',
        'estado',
        'destacado',
    ];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'precio_oferta' => 'decimal:2',
            'stock' => 'integer',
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

    public function tieneOferta(): bool
    {
        return $this->precio_oferta !== null && $this->precio_oferta < $this->precio;
    }
}
