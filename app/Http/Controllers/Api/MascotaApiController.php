<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mascota;
use App\Models\FotoMascota;
use App\Models\ReportePerdida;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class MascotaApiController extends Controller
{
    /**
     * aqui construi todas las rutas que quieran autenticacion
     */
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['indexPublico', 'showPublico']);
    }

    /**

     */

    /**
     * mostrar las rutas de las mascotas  (Público)
     * GET /api/mascotas-perdidas
     */
    public function indexPublico(Request $request): JsonResponse
    {
        $query = ReportePerdida::with(['mascota', 'mascota.fotos'])
            ->where('estado', 'activo')
            ->latest();

        // Filtro por ubicación , falta implementar tanto en la web y en la movil
        if ($request->has('estado')) {
            $query->where('estado_rep', 'LIKE', '%' . $request->estado . '%');
        }

        // Filtro por especie, tambien falta en la movil y en la web
        if ($request->has('especie')) {
            $query->whereHas('mascota', function($q) use ($request) {
                $q->where('especie', $request->especie);
            });
        }

        $reportes = $query->paginate(20);

        $data = $reportes->map(function($reporte) {
            return [
                'id' => $reporte->id,
                'mascota' => [
                    'id' => $reporte->mascota->id,
                    'nombre' => $reporte->mascota->nombre,
                    'especie' => $reporte->mascota->especie,
                    'raza' => $reporte->mascota->raza,
                    'color' => $reporte->mascota->color_primario,
                    'foto' => $reporte->mascota->fotos->first() ?
                        asset('storage/' . $reporte->mascota->fotos->first()->url_foto) : null,
                ],
                'descripcion' => $reporte->descripcion,
                'ubicacion' => $reporte->direccion_formateada,
                'fecha_extravio' => $reporte->fecha_extravio->format('d/m/Y'),
                'contacto' => $reporte->contacto_correo,
                'recompensa' => $reporte->recompensa ? '$' . $reporte->monto_recompensa : null,
                'fotos_lugar' => $reporte->fotos->map(function($foto) {
                    return asset('storage/' . $foto->url_foto);
                }),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data,
            'meta' => [
                'total' => $reportes->total(),
                'pagina_actual' => $reportes->currentPage(),
                'total_paginas' => $reportes->lastPage()
            ]
        ]);
    }

    /**
     * VER DETALLE DE MASCOTA PERDIDA (Público)
     * GET /api/mascotas-perdidas/{id}
     */
    public function showPublico($id): JsonResponse
    {
        $reporte = ReportePerdida::with(['mascota', 'mascota.fotos', 'fotos'])
            ->where('id', $id)
            ->where('estado', 'activo')
            ->first();

        if (!$reporte) {
            return response()->json([
                'success' => false,
                'message' => 'Reporte no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $reporte->id,
                'mascota' => [
                    'id' => $reporte->mascota->id,
                    'nombre' => $reporte->mascota->nombre,
                    'especie' => $reporte->mascota->especie,
                    'raza' => $reporte->mascota->raza,
                    'color_primario' => $reporte->mascota->color_primario,
                    'color_secundario' => $reporte->mascota->color_secundario,
                    'sexo' => $reporte->mascota->sexo,
                    'fotos' => $reporte->mascota->fotos->map(function($foto) {
                        return asset('storage/' . $foto->url_foto);
                    }),
                ],
                'descripcion' => $reporte->descripcion,
                'ubicacion' => [
                    'calle' => $reporte->calle,
                    'colonia' => $reporte->colonia,
                    'estado' => $reporte->estado_rep,
                    'direccion' => $reporte->direccion_formateada,
                    'latitud' => $reporte->latitud,
                    'longitud' => $reporte->longitud,
                ],
                'fecha_extravio' => $reporte->fecha_extravio->format('d/m/Y'),
                'hora' => $reporte->hora_aproximada,
                'detalles' => [
                    'collar' => $reporte->lleva_collar ? $reporte->descripcion_collar : 'No lleva collar',
                    'recompensa' => $reporte->recompensa ? '$' . $reporte->monto_recompensa : 'No ofrece recompensa',
                ],
                'contacto' => [
                    'nombre' => $reporte->contacto_nombre,
                    'email' => $reporte->contacto_correo,
                ],
                'fotos_lugar' => $reporte->fotos->map(function($foto) {
                    return asset('storage/' . $foto->url_foto);
                }),
            ]
        ]);
    }

    /**
     * esta es la parte privada
     */

    /**
     * REGISTRAR MASCOTA (Requiere login)
     * POST /api/mascotas
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:100',
            'especie' => 'required|in:perro,gato,otro',
            'raza' => 'required|string|max:100',
            'color_primario' => 'required|string|max:80',
            'color_secundario' => 'nullable|string|max:200',
            'sexo' => 'required|in:macho,hembra',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Guardar foto
            $foto = $request->file('foto');
            $nombreFoto = 'mascota_' . time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();
            $rutaFoto = $foto->storeAs('mascotas', $nombreFoto, 'public');

            // Crear mascota
            $mascota = Mascota::create([
                'usuario_id' => auth()->id(),
                'nombre' => $request->nombre,
                'especie' => $request->especie,
                'raza' => $request->raza,
                'color_primario' => $request->color_primario,
                'color_secundario' => $request->color_secundario,
                'sexo' => $request->sexo,
                'estado_actual' => 'registrada',
            ]);

            // Guardar foto en la tabla de fotos
            FotoMascota::create([
                'mascota_id' => $mascota->id,
                'url_foto' => $rutaFoto,
                'es_principal' => true,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Mascota registrada exitosamente',
                'data' => [
                    'id' => $mascota->id,
                    'nombre' => $mascota->nombre,
                    'especie' => $mascota->especie,
                    'foto' => asset('storage/' . $rutaFoto),
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * VER MIS MASCOTAS (Requiere login)
     * GET /api/mascotas
     */
    public function index(): JsonResponse
    {
        $mascotas = Mascota::with('fotos')
            ->where('usuario_id', auth()->id())
            ->latest()
            ->get()
            ->map(function($mascota) {
                return [
                    'id' => $mascota->id,
                    'nombre' => $mascota->nombre,
                    'especie' => $mascota->especie,
                    'raza' => $mascota->raza,
                    'color' => $mascota->color_primario,
                    'sexo' => $mascota->sexo,
                    'estado' => $mascota->estado_actual,
                    'foto' => $mascota->fotos->first() ?
                        asset('storage/' . $mascota->fotos->first()->url_foto) : null,
                    'perdida' => $mascota->estado_actual === 'perdida',
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $mascotas
        ]);
    }

    /**
     * VER DETALLE DE MI MASCOTA (Requiere login)
     * GET /api/mascotas/{id}
     */
    public function show($id): JsonResponse
    {
        $mascota = Mascota::with(['fotos', 'reportes' => function($q) {
            $q->latest()->limit(1);
        }])->find($id);

        if (!$mascota) {
            return response()->json([
                'success' => false,
                'message' => 'Mascota no encontrada'
            ], 404);
        }

        if ($mascota->usuario_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado'
            ], 403);
        }

        $reporteActivo = $mascota->reportes->where('estado', 'activo')->first();

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $mascota->id,
                'nombre' => $mascota->nombre,
                'especie' => $mascota->especie,
                'raza' => $mascota->raza,
                'color_primario' => $mascota->color_primario,
                'color_secundario' => $mascota->color_secundario,
                'sexo' => $mascota->sexo,
                'estado' => $mascota->estado_actual,
                'fotos' => $mascota->fotos->map(function($foto) {
                    return asset('storage/' . $foto->url_foto);
                }),
                'reporte_activo' => $reporteActivo ? [
                    'id' => $reporteActivo->id,
                    'fecha' => $reporteActivo->fecha_extravio->format('d/m/Y'),
                    'ubicacion' => $reporteActivo->direccion_formateada,
                ] : null,
            ]
        ]);
    }

    /**
     * EDITAR MIS  MASCOTA (Requiere login)
     * PUT /api/mascotas/{id}
     */
    public function update(Request $request, $id): JsonResponse
    {
        $mascota = Mascota::find($id);

        if (!$mascota) {
            return response()->json([
                'success' => false,
                'message' => 'Mascota no encontrada'
            ], 404);
        }

        if ($mascota->usuario_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'nombre' => 'sometimes|string|max:100',
            'raza' => 'sometimes|string|max:100',
            'color_primario' => 'sometimes|string|max:80',
            'color_secundario' => 'nullable|string|max:200',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Actualizar foto si se envió una nueva
        if ($request->hasFile('foto')) {
            // Eliminar foto anterior
            $fotoAnterior = $mascota->fotos()->where('es_principal', true)->first();
            if ($fotoAnterior) {
                Storage::disk('public')->delete($fotoAnterior->url_foto);
                $fotoAnterior->delete();
            }

            // Guardar nueva foto
            $foto = $request->file('foto');
            $nombreFoto = 'mascota_' . time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();
            $rutaFoto = $foto->storeAs('mascotas', $nombreFoto, 'public');

            FotoMascota::create([
                'mascota_id' => $mascota->id,
                'url_foto' => $rutaFoto,
                'es_principal' => true,
            ]);
        }

        // Actualizar datos
        $mascota->update($request->only([
            'nombre', 'raza', 'color_primario', 'color_secundario'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Mascota actualizada',
            'data' => [
                'id' => $mascota->id,
                'nombre' => $mascota->nombre,
                'foto' => $mascota->fotos()->where('es_principal', true)->first() ?
                    asset('storage/' . $mascota->fotos()->where('es_principal', true)->first()->url_foto) : null,
            ]
        ]);
    }

    /**
     * REPORTAR MASCOTA COMO PERDIDA (Requiere login)
     * POST /api/mascotas/{id}/reportar-perdida
     */
    public function reportarPerdida(Request $request, $id): JsonResponse
    {
        $mascota = Mascota::find($id);

        if (!$mascota) {
            return response()->json([
                'success' => false,
                'message' => 'Mascota no encontrada'
            ], 404);
        }

        if ($mascota->usuario_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Solo puedes reportar tus propias mascotas'
            ], 403);
        }

        if ($mascota->estado_actual === 'perdida') {
            return response()->json([
                'success' => false,
                'message' => 'Esta mascota ya está reportada como perdida'
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'descripcion' => 'required|string|min:10|max:1000',
            'calle' => 'required|string|max:150',
            'colonia' => 'required|string|max:120',
            'estado' => 'required|string|max:120',
            'latitud' => 'required|numeric',
            'longitud' => 'required|numeric',
            'fecha_extravio' => 'required|date|before_or_equal:today',
            'contacto_nombre' => 'required|string|max:200',
            'contacto_correo' => 'required|email',
            'recompensa' => 'nullable|boolean',
            'monto_recompensa' => 'required_if:recompensa,1|nullable|numeric|min:0',
            'fotos' => 'nullable|array|max:5',
            'fotos.*' => 'image|mimes:jpeg,png,jpg|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Crear reporte
            $reporte = ReportePerdida::create([
                'mascota_id' => $mascota->id,
                'reportado_por' => auth()->id(),
                'descripcion' => $request->descripcion,
                'calle' => $request->calle,
                'colonia' => $request->colonia,
                'estado_rep' => $request->estado,
                'direccion_formateada' => $request->calle . ', ' . $request->colonia . ', ' . $request->estado,
                'latitud' => $request->latitud,
                'longitud' => $request->longitud,
                'metodo_ubicacion' => 'manual',
                'fecha_extravio' => $request->fecha_extravio,
                'lleva_collar' => $request->lleva_collar ?? false,
                'descripcion_collar' => $request->descripcion_collar,
                'recompensa' => $request->recompensa ?? false,
                'monto_recompensa' => $request->monto_recompensa,
                'contacto_nombre' => $request->contacto_nombre,
                'contacto_correo' => $request->contacto_correo,
                'estado' => 'activo',
            ]);

            // Marcar mascota como perdida
            $mascota->update(['estado_actual' => 'perdida']);

            // Guardar fotos del lugar
            if ($request->hasFile('fotos')) {
                foreach ($request->file('fotos') as $index => $foto) {
                    $nombreFoto = 'reporte_' . $reporte->id . '_' . ($index + 1) . '_' . time() . '.' . $foto->getClientOriginalExtension();
                    $rutaFoto = $foto->storeAs('reportes', $nombreFoto, 'public');

                    $reporte->fotos()->create([
                        'url_foto' => $rutaFoto,
                        'orden' => $index + 1,
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Mascota reportada como perdida. Ahora es visible públicamente.',
                'data' => [
                    'reporte_id' => $reporte->id,
                    'mascota' => $mascota->nombre,
                    'fecha' => $reporte->fecha_extravio->format('d/m/Y'),
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al reportar: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * MARCAR MASCOTA COMO RECUPERADA (Requiere login)
     * POST /api/mascotas/{id}/recuperada
     */
    public function marcarRecuperada($id): JsonResponse
    {
        $mascota = Mascota::find($id);

        if (!$mascota) {
            return response()->json([
                'success' => false,
                'message' => 'Mascota no encontrada'
            ], 404);
        }

        if ($mascota->usuario_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado'
            ], 403);
        }

        if ($mascota->estado_actual !== 'perdida') {
            return response()->json([
                'success' => false,
                'message' => 'Esta mascota no está reportada como perdida'
            ], 400);
        }

        // Marcar como encontrada
        $mascota->update(['estado_actual' => 'encontrada']);

        // Cerrar reporte activo
        $reporteActivo = ReportePerdida::where('mascota_id', $mascota->id)
            ->where('estado', 'activo')
            ->first();

        if ($reporteActivo) {
            $reporteActivo->update([
                'estado' => 'encontrado',
                'encontrado_en' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Mascota marcada como recuperada. El reporte ya no es visible públicamente.'
        ]);
    }

    /**
     * ELIMINAR MASCOTA (Requiere login)
     * DELETE /api/mascotas/{id}
     */
    public function destroy($id): JsonResponse
    {
        $mascota = Mascota::find($id);

        if (!$mascota) {
            return response()->json([
                'success' => false,
                'message' => 'Mascota no encontrada'
            ], 404);
        }

        if ($mascota->usuario_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado'
            ], 403);
        }

        if ($mascota->estado_actual === 'perdida') {
            return response()->json([
                'success' => false,
                'message' => 'No puedes eliminar una mascota que está reportada como perdida'
            ], 400);
        }

        // Eliminar fotos
        foreach ($mascota->fotos as $foto) {
            Storage::disk('public')->delete($foto->url_foto);
        }

        $mascota->delete();

        return response()->json([
            'success' => true,
            'message' => 'Mascota eliminada'
        ]);
    }
}