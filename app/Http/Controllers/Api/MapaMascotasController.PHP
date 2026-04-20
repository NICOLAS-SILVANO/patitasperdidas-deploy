<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mascota;
use App\Enums\EstadoMascota;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class MapaMascotasController extends Controller
{
    /**
     * Obtener todas las mascotas reportadas como perdidas para el mapa
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getMascotasMapa(Request $request): JsonResponse
    {
        try {
            // Obtener todas las mascotas que están perdidas
            $mascotasReportadas = Mascota::where('estado_actual', EstadoMascota::Perdida)
                ->with(['fotoPrincipal', 'reportesPerdidas' => function($query) {
                    $query->where('estado', 'activo')->latest();
                }])
                ->get()
                ->filter(function($mascota) {
                    // Filtrar las que tienen reporte activo
                    return $mascota->reporteActivo() !== null;
                });

            // Preparar los datos para el mapa
            $marcadores = $mascotasReportadas->map(function ($mascota) {
                $reporte = $mascota->reporteActivo();

                if (!$reporte) {
                    return null;
                }

                return [
                    'id' => $mascota->id,
                    'nombre' => $mascota->nombre,
                    'especie' => $mascota->especie instanceof \UnitEnum
                        ? $mascota->especie->value
                        : $mascota->especie,
                    'raza' => $mascota->raza,
                    'color_primario' => $mascota->color_primario,
                    'color_secundario' => $mascota->color_secundario,
                    'sexo' => $mascota->sexo instanceof \UnitEnum
                        ? $mascota->sexo->value
                        : $mascota->sexo,
                    'latitud' => (float) $reporte->latitud,
                    'longitud' => (float) $reporte->longitud,
                    'fecha_extravio' => $reporte->fecha_extravio
                        ? $reporte->fecha_extravio->format('Y-m-d')
                        : null,
                    'fecha_extravio_formateada' => $reporte->fecha_extravio
                        ? $reporte->fecha_extravio->format('d/m/Y')
                        : 'No especificada',
                    'hora_aproximada' => $reporte->hora_aproximada,
                    'descripcion' => $reporte->descripcion,
                    'direccion_formateada' => $reporte->direccion_formateada,
                    'calle' => $reporte->calle,
                    'colonia' => $reporte->colonia,
                    'estado_rep' => $reporte->estado_rep,
                    'recompensa' => (bool) $reporte->recompensa,
                    'monto_recompensa' => $reporte->monto_recompensa,
                    'lleva_collar' => (bool) $reporte->lleva_collar,
                    'descripcion_collar' => $reporte->descripcion_collar,
                    'foto_url' => $mascota->foto_url, // Accessor que ya tienes
                    'contacto_nombre' => $reporte->contacto_nombre,
                    'contacto_correo' => $reporte->contacto_correo,
                    'created_at' => $mascota->created_at->toISOString(),
                    'updated_at' => $mascota->updated_at->toISOString(),
                ];
            })->filter()->values(); // Eliminar null y reindexar

            // Respuesta exitosa
            return response()->json([
                'success' => true,
                'data' => $marcadores,
                'total' => $marcadores->count(),
                'message' => 'Mascotas obtenidas exitosamente'
            ], 200);

        } catch (\Exception $e) {
            // Respuesta de error
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las mascotas: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    /**
     * Obtener detalles de una mascota específica por ID
     *
     * @param int $id
     * @return JsonResponse
     */
    public function getMascotaDetalle($id): JsonResponse
    {
        try {
            $mascota = Mascota::where('estado_actual', EstadoMascota::Perdida)
                ->with(['fotoPrincipal', 'reportesPerdidas' => function($query) {
                    $query->where('estado', 'activo')->latest();
                }])
                ->find($id);

            if (!$mascota) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mascota no encontrada',
                    'data' => null
                ], 404);
            }

            $reporte = $mascota->reporteActivo();

            if (!$reporte) {
                return response()->json([
                    'success' => false,
                    'message' => 'Esta mascota no tiene un reporte activo',
                    'data' => null
                ], 404);
            }

            // Obtener todas las fotos del reporte
            $fotosReporte = $reporte->fotos()->orderBy('orden')->get();

            // Preparar datos detallados
            $detalle = [
                'id' => $mascota->id,
                'nombre' => $mascota->nombre,
                'especie' => $mascota->especie instanceof \UnitEnum
                    ? $mascota->especie->value
                    : $mascota->especie,
                'raza' => $mascota->raza,
                'color_primario' => $mascota->color_primario,
                'color_secundario' => $mascota->color_secundario,
                'sexo' => $mascota->sexo instanceof \UnitEnum
                    ? $mascota->sexo->value
                    : $mascota->sexo,
                'senas_particulares' => $mascota->senas_particulares,
                'latitud' => (float) $reporte->latitud,
                'longitud' => (float) $reporte->longitud,
                'fecha_extravio' => $reporte->fecha_extravio
                    ? $reporte->fecha_extravio->format('Y-m-d')
                    : null,
                'hora_aproximada' => $reporte->hora_aproximada,
                'descripcion' => $reporte->descripcion,
                'direccion_formateada' => $reporte->direccion_formateada,
                'calle' => $reporte->calle,
                'colonia' => $reporte->colonia,
                'estado_rep' => $reporte->estado_rep,
                'recompensa' => (bool) $reporte->recompensa,
                'monto_recompensa' => $reporte->monto_recompensa,
                'metodo_pago_recomp' => $reporte->metodo_pago_recomp,
                'lleva_collar' => (bool) $reporte->lleva_collar,
                'descripcion_collar' => $reporte->descripcion_collar,
                'foto_principal_url' => $mascota->foto_url,
                'fotos_reporte' => $fotosReporte->map(function($foto) {
                    return [
                        'id' => $foto->id,
                        'url' => Storage::disk('public')->url($foto->url_foto),
                        'orden' => $foto->orden
                    ];
                }),
                'contacto_nombre' => $reporte->contacto_nombre,
                'contacto_correo' => $reporte->contacto_correo,
                'created_at' => $mascota->created_at->toISOString(),
            ];

            return response()->json([
                'success' => true,
                'data' => $detalle,
                'message' => 'Detalles obtenidos exitosamente'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los detalles: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    /**
     * Obtener mascotas por filtros (especie, rango de fechas, etc.)
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getMascotasFiltradas(Request $request): JsonResponse
    {
        try {
            $query = Mascota::where('estado_actual', EstadoMascota::Perdida)
                ->with(['fotoPrincipal', 'reportesPerdidas' => function($q) {
                    $q->where('estado', 'activo')->latest();
                }]);

            // Filtrar por especie
            if ($request->has('especie') && $request->especie) {
                $query->where('especie', $request->especie);
            }

            // Filtrar por sexo
            if ($request->has('sexo') && $request->sexo) {
                $query->where('sexo', $request->sexo);
            }

            // Filtrar por rango de fechas
            if ($request->has('fecha_desde') && $request->fecha_desde) {
                $query->whereHas('reportesPerdidas', function($q) use ($request) {
                    $q->where('fecha_extravio', '>=', $request->fecha_desde);
                });
            }

            if ($request->has('fecha_hasta') && $request->fecha_hasta) {
                $query->whereHas('reportesPerdidas', function($q) use ($request) {
                    $q->where('fecha_extravio', '<=', $request->fecha_hasta);
                });
            }

            // Filtrar por recompensa
            if ($request->has('con_recompensa')) {
                $conRecompensa = filter_var($request->con_recompensa, FILTER_VALIDATE_BOOLEAN);
                $query->whereHas('reportesPerdidas', function($q) use ($conRecompensa) {
                    $q->where('recompensa', $conRecompensa);
                });
            }

            // Limitar resultados (por defecto 100, máximo 500)
            $limit = min($request->get('limit', 100), 500);

            $mascotas = $query->limit($limit)->get()
                ->filter(function($mascota) {
                    return $mascota->reporteActivo() !== null;
                });

            $marcadores = $mascotas->map(function ($mascota) {
                $reporte = $mascota->reporteActivo();

                return [
                    'id' => $mascota->id,
                    'nombre' => $mascota->nombre,
                    'especie' => $mascota->especie instanceof \UnitEnum
                        ? $mascota->especie->value
                        : $mascota->especie,
                    'raza' => $mascota->raza,
                    'latitud' => (float) $reporte->latitud,
                    'longitud' => (float) $reporte->longitud,
                    'foto_url' => $mascota->foto_url,
                    'fecha_extravio' => $reporte->fecha_extravio
                        ? $reporte->fecha_extravio->format('Y-m-d')
                        : null,
                    'recompensa' => (bool) $reporte->recompensa,
                ];
            })->values();

            return response()->json([
                'success' => true,
                'data' => $marcadores,
                'total' => $marcadores->count(),
                'filtros_aplicados' => $request->all(),
                'message' => 'Mascotas filtradas obtenidas exitosamente'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al filtrar las mascotas: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    }
}