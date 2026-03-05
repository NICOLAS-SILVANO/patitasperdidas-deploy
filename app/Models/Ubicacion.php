<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ubicacion extends Model
{
    use HasFactory;

    protected $table = 'ubicaciones';

    protected $fillable = [
        'ciudad',
        'estado_provincia',
        'pais',
        'codigo_postal',
        'latitud',
        'longitud',
    ];

    protected function casts(): array
    {
        return [
            'latitud' => 'decimal:7',
            'longitud' => 'decimal:7',
        ];
    }

    public function usuarios(): HasMany
    {
        return $this->hasMany(Usuario::class, 'ubicacion_id');
    }

    public function perfilesComerciales(): HasMany
    {
        return $this->hasMany(PerfilComercial::class, 'ubicacion_id');
    }

    public function reportesPerdidos(): HasMany
    {
        return $this->hasMany(ReportePerdida::class, 'ubicacion_id');
    }

    public function avistamientos(): HasMany
    {
        return $this->hasMany(Avistamiento::class, 'ubicacion_id');
    }

    public function getNombreCompletoAttribute(): string
    {
        return implode(', ', array_filter([
            $this->ciudad,
            $this->estado_provincia,
            $this->pais,
        ]));
    }
}
