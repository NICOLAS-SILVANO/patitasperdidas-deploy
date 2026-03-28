<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReporteResource extends JsonResource
{
    public function toArray($request)
    {
        $mascota = $this->mascota;
        $fotos = $this->fotos;

        return [
            'id' => $this->id,
            'mascota' => [
                'id' => $mascota->id ?? null,
                'nombre' => $mascota->nombre ?? 'Sin nombre',
                'especie' => $mascota->especie ?? null,
                'raza' => $mascota->raza ?? null,
                'color' => $mascota->color ?? null,
                'edad' => $mascota->edad ?? null,
                'sexo' => $mascota->sexo ?? null,
                'tamanio' => $mascota->tamanio ?? null,
                'foto_url' => $mascota->foto_url ?? null,
            ],
            'fotos' => FotoResource::collection($fotos),
            'fecha_extravio' => $this->fecha_extravio?->format('Y-m-d'),
            'fecha_extravio_humano' => $this->fecha_extravio?->diffForHumans(),
            'ubicacion' => [
                'texto' => $this->ubicacion_perdida,
                'latitud' => (float) $this->latitud,
                'longitud' => (float) $this->longitud,
            ],
            'descripcion' => $this->descripcion,
            'lleva_collar' => (bool) $this->lleva_collar,
            'descripcion_collar' => $this->descripcion_collar,
            'recompensa' => [
                'hay_recompensa' => (bool) $this->recompensa,
                'monto' => $this->monto_recompensa ? (float) $this->monto_recompensa : null,
                'monto_formateado' => $this->monto_recompensa ? '$' . number_format($this->monto_recompensa, 2) : null,
                'metodo_pago' => $this->metodo_pago_recomp,
            ],
            'contacto' => [
                'nombre' => $this->contacto_nombre,
                'correo' => $this->contacto_correo,
                'telefono' => $this->contacto_telefono ?? null,
                'whatsapp' => $this->contacto_whatsapp ?? null,
            ],
            'estado' => $this->estado,
            'estadisticas' => [
                'total_avistamientos' => $this->avistamientos()->count(),
                'ultimo_avistamiento' => $this->avistamientos()->latest()->first()?->created_at?->diffForHumans(),
            ],
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}