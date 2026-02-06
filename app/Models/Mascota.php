<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mascota extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Nombre de la tabla
     */
    protected $table = 'mascotas';

    /**
     * Atributos asignables en masa
     */
    protected $fillable = [
        'usuario_id',
        'nombre',
        'tipo',
        'raza',
        'color_primario',
        'color_secundario',
        'sexo',
        'edad_aproximada',
        'tamano',
        'estado',
        'estado_caso',
        'descripcion',
        'circunstancias',
        'foto_principal',
        'galeria_fotos',
        'ultima_ubicacion_conocida',
        'latitud',
        'longitud',
        'ciudad',
        'estado_provincia',
        'fecha_perdida_encontrada',
        'fecha_resolucion',
        'telefono_contacto',
        'email_contacto',
        'visible',
        'verificado',
        'recompensa',
        'historial_clinico',
        'conductas',
        'senias_particulares',
    ];

    /**
     * Atributos que deben ser casteados
     */
    protected $casts = [
        'fecha_perdida_encontrada' => 'date',
        'fecha_resolucion' => 'date',
        'visible' => 'boolean',
        'verificado' => 'boolean',
        'latitud' => 'decimal:7',
        'longitud' => 'decimal:7',
        'recompensa' => 'decimal:2',
        'galeria_fotos' => 'array',
    ];

    /**
     * Relación con Usuario (dueño/reportante)
     */
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id', 'id_usuario');
    }

    /**
     * Scope para mascotas visibles
     */
    public function scopeVisible($query)
    {
        return $query->where('visible', true);
    }

    /**
     * Scope para casos activos
     */
    public function scopeActivo($query)
    {
        return $query->where('estado_caso', 'activo');
    }

    /**
     * Scope para mascotas perdidas
     */
    public function scopePerdidas($query)
    {
        return $query->where('estado', 'perdida');
    }

    /**
     * Scope para mascotas encontradas
     */
    public function scopeEncontradas($query)
    {
        return $query->where('estado', 'encontrada');
    }

    /**
     * Obtener URL de la foto principal
     */
    public function getFotoUrlAttribute()
    {
        if ($this->foto_principal) {
            return asset('storage/' . $this->foto_principal);
        }
        return asset('images/default-pet.png'); // Imagen por defecto
    }

    /**
     * Verificar si el caso está activo
     */
    public function estaActivo(): bool
    {
        return $this->estado_caso === 'activo';
    }

    /**
     * Verificar si está perdida
     */
    public function estaPerdida(): bool
    {
        return $this->estado === 'perdida';
    }

    /**
     * Verificar si fue encontrada
     */
    public function fueEncontrada(): bool
    {
        return $this->estado === 'encontrada';
    }

    /**
     * Marcar como resuelta
     */
    public function marcarComoResuelta()
    {
        $this->update([
            'estado_caso' => 'resuelto',
            'fecha_resolucion' => now(),
        ]);
    }

    /**
     * Marcar como cerrada
     */
    public function cerrarCaso()
    {
        $this->update([
            'estado_caso' => 'cerrado',
            'fecha_resolucion' => now(),
        ]);
    }
}
