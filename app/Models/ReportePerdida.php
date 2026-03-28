<?php

namespace App\Models;

use App\Enums\EstadoReporte;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReportePerdida extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla
     */
    protected $table = 'reportes_perdidos';

    /**
     * Atributos asignables en masa
     */
    protected $fillable = [
        'mascota_id',
        'reportado_por',
        'fecha_extravio',
        'hora_aproximada',
        'descripcion',
        'circunstancias',
        'ubicacion_id',
        'direccion_formateada',
        'calle',
        'colonia',
        'estado_rep',
        'latitud',
        'longitud',
        'lleva_collar',
        'descripcion_collar',
        'recompensa',
        'monto_recompensa',
        'metodo_pago_recomp',
        'metodo_ubicacion',
        'precision_metros',
        'contacto_nombre',
        'contacto_correo',
        'estado',
        'encontrado_en',
        'fecha_resolucion',
        'descripcion_resolucion',
    ];

    /**
     * Atributos que deben ser casteados
     */
    protected function casts(): array
    {
        return [
            'fecha_extravio' => 'date',
            'recompensa' => 'boolean',
            'monto_recompensa' => 'decimal:2',
            'lleva_collar' => 'boolean',
            'latitud' => 'decimal:7',
            'longitud' => 'decimal:7',
            'estado' => EstadoReporte::class,
            'precision_metros' => 'decimal:2',
            'encontrado_en' => 'datetime',
            'fecha_resolucion' => 'date',
        ];
    }

    /**
     * Relación con Mascota
     */
    public function mascota(): BelongsTo
    {
        return $this->belongsTo(Mascota::class);
    }

    /**
     * Relación con Usuario (quien reporta)
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'reportado_por');
    }

    /**
     * Relación con Fotos del Reporte (hasta 5 fotos)
     */
    public function fotos(): HasMany
    {
        return $this->hasMany(FotoReportePerdida::class, 'reporte_id');
    }

    /**
     * Relación con Avistamientos
     */
    public function avistamientos(): HasMany
    {
        return $this->hasMany(Avistamiento::class, 'reporte_id');
    }

    /**
     * Relación con el último avistamiento verificado
     */
    public function ultimoAvistamiento()
    {
        return $this->hasOne(Avistamiento::class)
            ->where('verificado', true)
            ->latest('fecha_avistamiento')
            ->latest('created_at');
    }

    /**
     * Scope para reportes activos
     */
    public function scopeActivos($query)
    {
        return $query->where('estado', EstadoReporte::Activo);
    }

    /**
     * Scope para buscar reportes cerca de una ubicación
     */
    public function scopeCercaDe($query, float $latitud, float $longitud, float $radiusKm = 10)
    {
        $earthRadiusKm = 6371;

        return $query->selectRaw("
            *,
            (
                {$earthRadiusKm} * acos(
                    cos(radians(?)) *
                    cos(radians(latitud)) *
                    cos(radians(longitud) - radians(?)) +
                    sin(radians(?)) *
                    sin(radians(latitud))
                )
            ) AS distancia_km
        ", [$latitud, $longitud, $latitud])
            ->having('distancia_km', '<=', $radiusKm)
            ->orderBy('distancia_km');
    }

    /**
     * Marcar como resuelto
     */
    public function marcarComoResuelto(?string $descripcion = null): void
    {
        $this->update([
            'estado' => EstadoReporte::Encontrado,
            'fecha_resolucion' => now(),
            'descripcion_resolucion' => $descripcion,
        ]);

        $this->mascota->marcarComoEncontrada();
    }

    /**
     * Cerrar reporte
     */
    public function cerrar(): void
    {
        $this->update([
            'estado' => EstadoReporte::Cerrado,
            'fecha_resolucion' => now(),
        ]);
    }

    /**
     * Verificar si está activo
     */
    public function estaActivo(): bool
    {
        return $this->estado === EstadoReporte::Activo;
    }

    /**
     * Verificar si tiene ubicación
     */
    public function tieneUbicacion(): bool
    {
        return $this->latitud !== null && $this->longitud !== null;
    }

    /**
     * Obtener total de avistamientos
     */
    public function getTotalAvistamientosAttribute(): int
    {
        return $this->avistamientos()->count();
    }

    /**
     * Obtener ubicación formateada para mostrar
     */
    public function getUbicacionPerdidaAttribute(): ?string
    {
        return $this->direccion_formateada ?? $this->direccion_manual;
    }

    /**
     * Dirección armada únicamente con los campos capturados manualmente
     */
    public function getDireccionManualAttribute(): ?string
    {
        $partes = array_filter([
            $this->calle,
            $this->colonia,
            $this->estado_rep,
        ]);

        return ! empty($partes) ? implode(', ', $partes) : null;
    }
}
