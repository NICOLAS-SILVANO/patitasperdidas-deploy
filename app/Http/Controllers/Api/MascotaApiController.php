<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mascota;
use App\Models\Adopcion;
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
        $this->middleware('auth:sanctum')->except([
            'indexPublico',
            'showPublico',
            'mascotasEnAdopcionPublico',
            'detalleAdopcionPublico']);
    }

    /**
     * mostrar las rutas de las mascotas (Público)
     * GET /api/mascotas-perdidas
     */
    public function indexPublico(Request $request): JsonResponse
    {
        $query = ReportePerdida::with(['mascota', 'mascota.fotos'])
            ->where('estado', 'activo')
            ->latest();

        if ($request->has('estado')) {
            $query->where('estado_rep', 'LIKE', '%' . $request->estado . '%');
        }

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
     * REGISTRAR MASCOTA (Requiere login)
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
            $foto = $request->file('foto');
            $nombreFoto = 'mascota_' . time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();
            $rutaFoto = $foto->storeAs('mascotas', $nombreFoto, 'public');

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
                    'en_adopcion' => $mascota->estado_actual === 'en_adopcion',
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $mascotas
        ]);
    }

    /**
     * VER DETALLE DE MI MASCOTA (Requiere login)
     */
    public function show($id): JsonResponse
    {
        $mascota = Mascota::with(['fotos', 'adopcion', 'reportes' => function($q) {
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
                'adopcion' => $mascota->adopcion ? [
                    'id' => $mascota->adopcion->id,
                    'descripcion' => $mascota->adopcion->descripcion ?? null,
                    'motivo' => $mascota->adopcion->motivo ?? null,
                    'convive_ninos' => (bool) ($mascota->adopcion->convive_ninos ?? false),
                    'convive_mascotas' => (bool) ($mascota->adopcion->convive_mascotas ?? false),
                    'telefono' => $mascota->adopcion->telefono ?? null,
                ] : null,
                'reporte_activo' => $reporteActivo ? [
                    'id' => $reporteActivo->id,
                    'fecha' => $reporteActivo->fecha_extravio->format('d/m/Y'),
                    'ubicacion' => $reporteActivo->direccion_formateada,
                ] : null,
            ]
        ]);
    }

    /**
     * EDITAR MASCOTA (Requiere login)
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

        if ($request->hasFile('foto')) {
            $fotoAnterior = $mascota->fotos()->where('es_principal', true)->first();
            if ($fotoAnterior) {
                Storage::disk('public')->delete($fotoAnterior->url_foto);
                $fotoAnterior->delete();
            }

            $foto = $request->file('foto');
            $nombreFoto = 'mascota_' . time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();
            $rutaFoto = $foto->storeAs('mascotas', $nombreFoto, 'public');

            FotoMascota::create([
                'mascota_id' => $mascota->id,
                'url_foto' => $rutaFoto,
                'es_principal' => true,
            ]);
        }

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

            $mascota->update(['estado_actual' => 'perdida']);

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
                'message' => 'Mascota reportada como perdida',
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

        $mascota->update(['estado_actual' => 'encontrada']);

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
            'message' => 'Mascota marcada como recuperada'
        ]);
    }

    /**
     * ELIMINAR MASCOTA (Requiere login)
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

        foreach ($mascota->fotos as $foto) {
            Storage::disk('public')->delete($foto->url_foto);
        }

        $mascota->delete();

        return response()->json([
            'success' => true,
            'message' => 'Mascota eliminada'
        ]);
    }

    // ==================== MÉTODOS DE ADOPCIÓN ====================

/**
 * LISTAR MASCOTAS EN ADOPCIÓN (Público)
 * GET /api/v1/mascotas-en-adopcion
 */
        public function mascotasEnAdopcionPublico(Request $request): JsonResponse
        {
            try {
                // 🔥 Importante: withoutGlobalScopes() para ignorar cualquier filtro oculto
                $query = Mascota::withoutGlobalScopes()
                    ->with(['fotoPrincipal', 'adopcion', 'usuario'])
                    ->where('estado_actual', 'en_adopcion');

                // Filtros opcionales
                if ($request->has('especie') && $request->especie) {
                    $query->where('especie', $request->especie);
                }

                if ($request->has('sexo') && $request->sexo) {
                    $query->where('sexo', $request->sexo);
                }

                if ($request->has('search') && $request->search) {
                    $query->where(function($q) use ($request) {
                        $q->where('nombre', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('raza', 'LIKE', '%' . $request->search . '%');
                    });
                }

                $mascotas = $query->latest()->paginate(12);

                $data = $mascotas->map(function($mascota) {
                    $adopcion = $mascota->adopcion;
                    $descripcion = $adopcion->descripcion ?? $adopcion->motivo ?? 'Sin descripción';

                    return [
                        'id' => $mascota->id,
                        'nombre' => $mascota->nombre,
                        'especie' => $mascota->especie instanceof \UnitEnum ? $mascota->especie->value : $mascota->especie,
                        'raza' => $mascota->raza,
                        'color_primario' => $mascota->color_primario,
                        'sexo' => $mascota->sexo instanceof \UnitEnum ? $mascota->sexo->value : $mascota->sexo,
                        'descripcion_adopcion' => $descripcion,
                        'motivo' => $adopcion->motivo ?? null,
                        'convive_con_ninos' => (bool) ($adopcion->convive_ninos ?? false),
                        'convive_con_mascotas' => (bool) ($adopcion->convive_mascotas ?? false),
                        'contacto' => [
                            'nombre' => $mascota->usuario->name ?? 'Dueño',
                            'telefono' => $adopcion->telefono ?? 'No especificado',
                            'email' => $mascota->usuario->email ?? 'No especificado',
                        ],
                        'foto' => $mascota->fotoPrincipal ?
                            asset('storage/' . $mascota->fotoPrincipal->url_foto) : null,
                        'fecha_publicacion' => $adopcion && $adopcion->created_at ?
                            $adopcion->created_at->format('d/m/Y') : date('d/m/Y'),
                    ];
                });

                return response()->json([
                    'success' => true,
                    'data' => $data,
                    'meta' => [
                        'total' => $mascotas->total(),
                        'pagina_actual' => $mascotas->currentPage(),
                        'total_paginas' => $mascotas->lastPage(),
                        'por_pagina' => $mascotas->perPage()
                    ]
                ]);

            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al cargar mascotas en adopción: ' . $e->getMessage()
                ], 500);
            }
        }

    /**
     * VER DETALLE DE MASCOTA EN ADOPCIÓN (Público)
     * GET /api/v1/mascotas-en-adopcion/{id}
     */
    public function detalleAdopcionPublico($id): JsonResponse
    {
        try {
            $mascota = Mascota::with(['fotoPrincipal', 'adopcion', 'fotos', 'usuario'])
                ->where('estado_actual', 'en_adopcion')
                ->find($id);

            if (!$mascota) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mascota no encontrada'
                ], 404);
            }

            $adopcion = $mascota->adopcion;

            if (!$adopcion) {
                return response()->json([
                    'success' => false,
                    'message' => 'Esta mascota no está en adopción'
                ], 404);
            }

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
                    'fotos' => $mascota->fotos->map(function($foto) {
                        return asset('storage/' . $foto->url_foto);
                    }),
                    'informacion_adopcion' => [
                        'descripcion' => $adopcion->descripcion ?? 'Sin descripción',
                        'motivo' => $adopcion->motivo ?? null,
                        'convive_con_ninos' => (bool) ($adopcion->convive_ninos ?? false),
                        'convive_con_mascotas' => (bool) ($adopcion->convive_mascotas ?? false),
                    ],
                    'contacto_directo' => [
                        'nombre' => $mascota->usuario->name ?? 'Dueño',
                        'telefono' => $adopcion->telefono ?? 'No especificado',
                        'email' => $mascota->usuario->email ?? 'No especificado',
                    ],
                    'fecha_publicacion' => $adopcion->created_at?->format('d/m/Y H:i') ?? date('d/m/Y H:i'),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar detalle: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * DAR EN ADOPCIÓN UNA MASCOTA (Requiere login)
     * POST /api/v1/mascotas/{id}/dar-adopcion
     */
    public function darAdopcion(Request $request, $id): JsonResponse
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
                'message' => 'Solo puedes dar en adopción tus propias mascotas'
            ], 403);
        }

        if ($mascota->estado_actual === 'perdida') {
            return response()->json([
                'success' => false,
                'message' => 'No puedes dar en adopción una mascota que está perdida'
            ], 400);
        }

        if ($mascota->estado_actual === 'en_adopcion') {
            return response()->json([
                'success' => false,
                'message' => 'Esta mascota ya está en adopción'
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'descripcion' => 'required|string|min:20|max:2000',
            'motivo' => 'nullable|string|max:500',
            'telefono' => 'required|string|max:20',
            'convive_ninos' => 'nullable|boolean',
            'convive_mascotas' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $adopcion = Adopcion::create([
                'mascota_id' => $mascota->id,
                'usuario_id' => auth()->id(),
                'ofrecida_por' => auth()->id(),
                'descripcion' => $request->descripcion,
                'motivo' => $request->motivo,
                'telefono' => $request->telefono,
                'convive_ninos' => $request->boolean('convive_ninos'),
                'convive_mascotas' => $request->boolean('convive_mascotas'),
                'estado' => 'disponible',
            ]);

            $mascota->update(['estado_actual' => 'en_adopcion']);

            return response()->json([
                'success' => true,
                'message' => 'Mascota publicada en adopción exitosamente',
                'data' => [
                    'adopcion_id' => $adopcion->id,
                    'mascota' => [
                        'id' => $mascota->id,
                        'nombre' => $mascota->nombre,
                        'estado' => $mascota->estado_actual,
                    ]
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al publicar en adopción: ' . $e->getMessage()
            ], 500);
        }
    }
/**
 * CANCELAR ADOPCIÓN (Requiere login)
 * POST /api/v1/mascotas/{id}/cancelar-adopcion
 */
public function cancelarAdopcion($id)
{
    $mascota = Mascota::findOrFail($id);

    // Verificar que la mascota pertenezca al usuario
    if ($mascota->usuario_id !== auth()->id()) {
        return response()->json([
            'success' => false,
            'message' => 'No tienes permiso para modificar esta mascota'
        ], 403);
    }

    // VERIFICAR QUE ESTÉ EN ADOPCIÓN
    if (!$mascota->estaEnAdopcion()) {  // Usando el método del modelo
        return response()->json([
            'success' => false,
            'message' => 'Esta mascota no está en adopción'
        ], 400);
    }

    // Buscar y eliminar el registro de adopción
    Adopcion::where('mascota_id', $mascota->id)->delete();

    // Marcar la mascota como registrada (usando el método del modelo)
    $mascota->marcarComoRegistrada();

    return response()->json([
        'success' => true,
        'message' => 'Adopción eliminada correctamente. La mascota vuelve a estado En Casa.',
        'data' => [
            'id' => $mascota->id,
            'nombre' => $mascota->nombre,
            'estado_actual' => $mascota->estado_actual
        ]
    ]);
}

    /**
     * MARCAR MASCOTA COMO ADOPTADA (Requiere login)
     * POST /api/v1/mascotas/{id}/marcar-adoptada
     */
    public function marcarAdoptada($id): JsonResponse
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

        if ($mascota->estado_actual !== 'en_adopcion') {
            return response()->json([
                'success' => false,
                'message' => 'Esta mascota no está en adopción'
            ], 400);
        }

        try {
            $mascota->update(['estado_actual' => 'adoptada']);

            if ($mascota->adopcion) {
                $mascota->adopcion->delete();
            }

            return response()->json([
                'success' => true,
                'message' => 'Mascota marcada como adoptada'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al marcar como adoptada: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * LISTAR MIS MASCOTAS EN ADOPCIÓN (Requiere login)
     * GET /api/v1/adopcion/mis-mascotas
     */
    public function misMascotasEnAdopcion(): JsonResponse
    {
        $mascotas = Mascota::with(['fotoPrincipal', 'adopcion', 'usuario'])
            ->where('usuario_id', auth()->id())
            ->where('estado_actual', 'en_adopcion')
            ->whereHas('adopcion')
            ->latest()
            ->get()
            ->map(function($mascota) {
                $adopcion = $mascota->adopcion;

                return [
                    'id' => $mascota->id,
                    'nombre' => $mascota->nombre,
                    'especie' => $mascota->especie,
                    'raza' => $mascota->raza,
                    'color_primario' => $mascota->color_primario,
                    'sexo' => $mascota->sexo,
                    'foto' => $mascota->fotoPrincipal ?
                        asset('storage/' . $mascota->fotoPrincipal->url_foto) : null,
                    'adopcion' => [
                        'descripcion' => $adopcion->descripcion ?? null,
                        'motivo' => $adopcion->motivo ?? null,
                        'telefono' => $adopcion->telefono ?? null,
                        'convive_ninos' => (bool) ($adopcion->convive_ninos ?? false),
                        'convive_mascotas' => (bool) ($adopcion->convive_mascotas ?? false),
                        'fecha_publicacion' => $adopcion->created_at?->format('d/m/Y') ?? date('d/m/Y'),
                    ],
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $mascotas
        ]);
    }
}