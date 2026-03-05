<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    use HasFactory;

    protected $table = 'categorias';

    /**
     * categorias solo tiene created_at (sin updated_at)
     */
    public $timestamps = false;

    const CREATED_AT = 'created_at';

    protected $fillable = [
        'nombre',
        'tipo',
        'icono',
        'activa',
    ];

    protected function casts(): array
    {
        return [
            'activa' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'categoria_id');
    }

    public function servicios(): HasMany
    {
        return $this->hasMany(Servicio::class, 'categoria_id');
    }

    public function scopeActivas($query)
    {
        return $query->where('activa', true);
    }
}
