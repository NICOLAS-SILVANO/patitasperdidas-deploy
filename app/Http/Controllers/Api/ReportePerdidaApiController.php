<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ReportePerdida;
use App\Models\Mascota;
use App\Enums\EstadoReporte;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReportePerdidaApiController extends Controller
{
    /**
     * Obtener TODOS los reportes (activos e inactivos)
     */
    public function todos()
    {
        try {
            $reportes = ReportePerdida::with([
                'mascota',
                'usuario',
                'fotos',
                'ultimoAvistamiento'
            ])->get();

            return response()->json([
                'success' => true,
                'data' => $this->formatReportes($reportes),
                'message' => 'Todos los reportes obtenidos exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los reportes',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Listar reportes activos con filtros
     */
    public function index(Request $request)
    {
        try {
            $query = ReportePerdida::with([
                    'mascota',
                    'usuario',
                    'fotos',
                    'ultimoAvistamiento'
                ])
                ->activos()
                ->publicos()
                ->verificados();

            // Filtro por tipo de mascota
            if ($request->has('tipo_mascota')) {
                $query->whereHas('mascota', function($q) use ($request) {
                    $q->where('tipo', $request->tipo_mascota);
                });
            }

            // Filtro por ciudad/estado
            if ($request->has('ciudad')) {
                $query->where('ciudad', 'like', '%' . $request->ciudad . '%');
            }

            if ($request->has('estado')) {
                $query->where('estado', 'like', '%' . $request->estado . '%');
            }

            // Filtro por ubicación (texto)
            if ($request->has('ubicacion')) {
                $query->where('ultima_ubicacion_vista', 'like', '%' . $request->ubicacion . '%');
            }

            // Búsqueda por nombre de mascota o descripción
            if ($request->has('busqueda')) {
                $busqueda = $request->busqueda;
                $query->where(function($q) use ($busqueda) {
                    $q->where('descripcion_momento', 'like', '%' . $busqueda . '%')
                      ->orWhereHas('mascota', function($subq) use ($busqueda) {
                          $subq->where('nombre', 'like', '%' . $busqueda . '%')
                               ->orWhere('raza', 'like', '%' . $busqueda . '%');
                      });
                });
            }

            // Filtro por recompensa
            if ($request->has('ofrece_recompensa') && $request->ofrece_recompensa) {
                $query->where('ofrece_recompensa', true);
            }

            // Ordenar por fecha (más recientes primero)
            $query->orderBy('created_at', 'desc');

            // Paginación
            $reportes = $query->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $this->formatReportesPaginated($reportes),
                'message' => 'Reportes activos obtenidos exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los reportes',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Obtener mis reportes (usuario autenticado)
     */
    public function misReportes(Request $request)
    {
        try {
            $usuario = Auth::user();

            $reportes = ReportePerdida::with(['mascota', 'fotos', 'ultimoAvistamiento'])
                ->where('usuario_id', $usuario->id_usuario)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $this->formatReportes($reportes),
                'message' => 'Mis reportes obtenidos exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener mis reportes',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Registrar un nuevo reporte
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            // Validar los datos de entrada
            $validator = Validator::make($request->all(), [
                'mascota_id' => 'required|exists:mascotas,id',
                'fecha_perdida' => 'required|date',
                'ultima_ubicacion_vista' => 'required|string|max:255',
                'latitud' => 'nullable|numeric',
                'longitud' => 'nullable|numeric',
                'ciudad' => 'nullable|string|max:100',
                'estado' => 'nullable|string|max:100',
                'descripcion_momento' => 'nullable|string',
                'ofrece_recompensa' => 'boolean',
                'monto_recompensa' => 'nullable|required_if:ofrece_recompensa,true|numeric|min:0',
                'metodo_pago_recompensa' => 'nullable|string|max:50',
                'telefono_contacto_emergencia' => 'required|string|max:20',
                'email_contacto_emergencia' => 'nullable|email|max:255',
                'es_publico' => 'boolean',
                'fotos' => 'nullable|array|max:4',
                'fotos.*' => 'image|mimes:jpeg,png,jpg|max:5120' // 5MB max
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Error de validación'
                ], Response::HTTP_BAD_REQUEST);
            }

            // Obtener usuario autenticado
            $usuario = Auth::user();

            // Verificar que la mascota pertenece al usuario
            $mascota = Mascota::find($request->mascota_id);
            if ($mascota->usuario_id != $usuario->id_usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'La mascota no pertenece al usuario autenticado'
                ], Response::HTTP_FORBIDDEN);
            }

            // Crear el reporte
            $reporte = ReportePerdida::create([
                'mascota_id' => $request->mascota_id,
                'usuario_id' => $usuario->id_usuario,
                'fecha_perdida' => $request->fecha_perdida,
                'ultima_ubicacion_vista' => $request->ultima_ubicacion_vista,
                'latitud' => $request->latitud,
                'longitud' => $request->longitud,
                'ciudad' => $request->ciudad,
                'estado' => $request->estado,
                'descripcion_momento' => $request->descripcion_momento,
                'ofrece_recompensa' => $request->ofrece_recompensa ?? false,
                'monto_recompensa' => $request->monto_recompensa,
                'metodo_pago_recompensa' => $request->metodo_pago_recompensa,
                'telefono_contacto_emergencia' => $request->telefono_contacto_emergencia,
                'email_contacto_emergencia' => $request->email_contacto_emergencia,
                'estado_reporte' => EstadoReporte::Activo,
                'es_publico' => $request->es_publico ?? true,
                'verificado_por_admin' => false // Requiere verificación de admin
            ]);

            // Procesar y guardar fotos si se enviaron
            if ($request->hasFile('fotos')) {
                foreach ($request->file('fotos') as $index => $foto) {
                    $path = $foto->store('reportes/' . $reporte->id, 'public');

                    // Guardar referencia en la tabla de fotos
                    $reporte->fotos()->create([
                        'url' => $path,
                        'es_principal' => ($index === 0) // Primera foto como principal
                    ]);
                }
            }

            DB::commit();

            // Cargar relaciones para la respuesta
            $reporte->load(['mascota', 'usuario', 'fotos']);

            return response()->json([
                'success' => true,
                'data' => $this->formatReporte($reporte),
                'message' => 'Reporte creado exitosamente. Pendiente de verificación.'
            ], Response::HTTP_CREATED);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el reporte',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Mostrar un reporte específico
     */
    public function show($id)
    {
        try {
            $reporte = ReportePerdida::with([
                    'mascota',
                    'usuario',
                    'fotos',
                    'avistamientos' => function($q) {
                        $q->latest('fecha_avistamiento');
                    },
                    'ultimoAvistamiento'
                ])
                ->find($id);

            if (!$reporte) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reporte no encontrado'
                ], Response::HTTP_NOT_FOUND);
            }

            return response()->json([
                'success' => true,
                'data' => $this->formatReporteDetallado($reporte),
                'message' => 'Reporte obtenido exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el reporte',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Actualizar un reporte
     */
    public function update(Request $request, $id)
    {
        try {
            $reporte = ReportePerdida::find($id);

            if (!$reporte) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reporte no encontrado'
                ], Response::HTTP_NOT_FOUND);
            }

            // Validar que el usuario sea el dueño del reporte
            $usuario = Auth::user();
            if ($reporte->usuario_id != $usuario->id_usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para actualizar este reporte'
                ], Response::HTTP_FORBIDDEN);
            }

            // Validar los datos
            $validator = Validator::make($request->all(), [
                'ultima_ubicacion_vista' => 'sometimes|string|max:255',
                'latitud' => 'nullable|numeric',
                'longitud' => 'nullable|numeric',
                'ciudad' => 'nullable|string|max:100',
                'descripcion_momento' => 'nullable|string',
                'telefono_contacto_emergencia' => 'sometimes|string|max:20',
                'email_contacto_emergencia' => 'nullable|email|max:255',
                'estado_reporte' => 'sometimes|in:Activo,Resuelto,Cerrado,Cancelado'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Error de validación'
                ], Response::HTTP_BAD_REQUEST);
            }

            // Actualizar el reporte
            $reporte->update($request->only([
                'ultima_ubicacion_vista',
                'latitud',
                'longitud',
                'ciudad',
                'descripcion_momento',
                'telefono_contacto_emergencia',
                'email_contacto_emergencia'
            ]));

            // Si se cambia el estado
            if ($request->has('estado_reporte')) {
                switch ($request->estado_reporte) {
                    case 'Resuelto':
                        $reporte->marcarComoResuelto($request->descripcion_resolucion);
                        break;
                    case 'Cerrado':
                        $reporte->cerrar();
                        break;
                    case 'Cancelado':
                        $reporte->cancelar();
                        break;
                }
            }

            return response()->json([
                'success' => true,
                'data' => $this->formatReporte($reporte->load(['mascota', 'fotos'])),
                'message' => 'Reporte actualizado exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el reporte',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Marcar reporte como resuelto
     */
    public function resolver(Request $request, $id)
    {
        try {
            $reporte = ReportePerdida::find($id);

            if (!$reporte) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reporte no encontrado'
                ], Response::HTTP_NOT_FOUND);
            }

            // Validar que el usuario sea el dueño del reporte
            $usuario = Auth::user();
            if ($reporte->usuario_id != $usuario->id_usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para resolver este reporte'
                ], Response::HTTP_FORBIDDEN);
            }

            $validator = Validator::make($request->all(), [
                'descripcion_resolucion' => 'nullable|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Error de validación'
                ], Response::HTTP_BAD_REQUEST);
            }

            $reporte->marcarComoResuelto($request->descripcion_resolucion);

            return response()->json([
                'success' => true,
                'message' => 'Reporte marcado como resuelto exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al resolver el reporte',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Reportes cerca de una ubicación
     */
    public function cercaDe(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'latitud' => 'required|numeric',
                'longitud' => 'required|numeric',
                'radio' => 'nullable|numeric|min:1|max:50'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Error de validación'
                ], Response::HTTP_BAD_REQUEST);
            }

            $radio = $request->get('radio', 10); // Radio por defecto: 10km

            $reportes = ReportePerdida::with(['mascota', 'fotos'])
                ->activos()
                ->publicos()
                ->verificados()
                ->cercaDe($request->latitud, $request->longitud, $radio)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $this->formatReportes($reportes),
                'message' => 'Reportes cercanos obtenidos exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener reportes cercanos',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Reportes de una mascota específica
     */
    public function porMascota($mascotaId)
    {
        try {
            $reportes = ReportePerdida::with(['mascota', 'fotos'])
                ->where('mascota_id', $mascotaId)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $this->formatReportes($reportes),
                'message' => 'Reportes de la mascota obtenidos exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener reportes de la mascota',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Eliminar (soft delete) un reporte
     */
    public function destroy($id)
    {
        try {
            $reporte = ReportePerdida::find($id);

            if (!$reporte) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reporte no encontrado'
                ], Response::HTTP_NOT_FOUND);
            }

            // Validar que el usuario sea el dueño del reporte
            $usuario = Auth::user();
            if ($reporte->usuario_id != $usuario->id_usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para eliminar este reporte'
                ], Response::HTTP_FORBIDDEN);
            }

            // Soft delete (usa SoftDeletes en el modelo)
            $reporte->delete();

            return response()->json([
                'success' => true,
                'message' => 'Reporte eliminado exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el reporte',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Formatear un reporte individual
     */
    private function formatReporte($reporte)
    {
        $data = [
            'id' => $reporte->id,
            'mascota' => [
                'id' => $reporte->mascota->id,
                'nombre' => $reporte->mascota->nombre,
                'tipo' => $reporte->mascota->tipo,
                'raza' => $reporte->mascota->raza,
                'color' => $reporte->mascota->color,
                'sexo' => $reporte->mascota->sexo,
                'senas_particulares' => $reporte->mascota->senas_particulares,
            ],
            'fecha_perdida' => $reporte->fecha_perdida->format('Y-m-d'),
            'ultima_ubicacion_vista' => $reporte->ultima_ubicacion_vista,
            'ubicacion' => $reporte->ubicacion_perdida,
            'coordenadas' => $reporte->tieneUbicacion() ? [
                'latitud' => $reporte->latitud,
                'longitud' => $reporte->longitud
            ] : null,
            'descripcion_momento' => $reporte->descripcion_momento,
            'recompensa' => $reporte->ofrece_recompensa ? [
                'monto' => $reporte->monto_recompensa,
                'metodo_pago' => $reporte->metodo_pago_recompensa
            ] : null,
            'contacto' => [
                'telefono' => $reporte->telefono_contacto_emergencia,
                'email' => $reporte->email_contacto_emergencia
            ],
            'fotos' => $reporte->fotos->map(function($foto) {
                return [
                    'id' => $foto->id,
                    'url' => $foto->url ? url('storage/' . $foto->url) : null,
                    'es_principal' => $foto->es_principal
                ];
            }),
            'estado_reporte' => $reporte->estado_reporte->value,
            'es_publico' => $reporte->es_publico,
            'verificado' => $reporte->verificado_por_admin,
            'created_at' => $reporte->created_at->format('Y-m-d H:i:s'),
        ];

        // Calcular días perdido solo si está activo
        if ($reporte->estaActivo()) {
            $data['dias_perdido'] = $reporte->fecha_perdida->diffInDays(now());
        }

        // Agregar último avistamiento si existe
        if ($reporte->ultimoAvistamiento) {
            $data['ultimo_avistamiento'] = [
                'fecha' => $reporte->ultimoAvistamiento->fecha_avistamiento->format('Y-m-d H:i'),
                'ubicacion' => $reporte->ultimoAvistamiento->ubicacion
            ];
        }

        return $data;
    }

    /**
     * Formatear reportes para listado
     */
    private function formatReportes($reportes)
    {
        return $reportes->map(function($reporte) {
            return $this->formatReporte($reporte);
        });
    }

    /**
     * Formatear reportes paginados
     */
    private function formatReportesPaginated($paginated)
    {
        return [
            'current_page' => $paginated->currentPage(),
            'data' => $this->formatReportes($paginated->items()),
            'first_page_url' => $paginated->url(1),
            'from' => $paginated->firstItem(),
            'last_page' => $paginated->lastPage(),
            'last_page_url' => $paginated->url($paginated->lastPage()),
            'next_page_url' => $paginated->nextPageUrl(),
            'path' => $paginated->path(),
            'per_page' => $paginated->perPage(),
            'prev_page_url' => $paginated->previousPageUrl(),
            'to' => $paginated->lastItem(),
            'total' => $paginated->total(),
        ];
    }

    /**
     * Formatear reporte detallado
     */
    private function formatReporteDetallado($reporte)
    {
        $data = $this->formatReporte($reporte);

        $data['usuario'] = [
            'id' => $reporte->usuario->id_usuario,
            'nombre' => $reporte->usuario->nombre . ' ' . $reporte->usuario->apellido,
            'telefono' => $reporte->usuario->telefono,
            'email' => $reporte->usuario->email
        ];

        $data['avistamientos'] = $reporte->avistamientos->map(function($avistamiento) {
            return [
                'id' => $avistamiento->id,
                'fecha' => $avistamiento->fecha_avistamiento->format('Y-m-d H:i'),
                'ubicacion' => $avistamiento->ubicacion,
                'descripcion' => $avistamiento->descripcion,
                'verificado' => $avistamiento->verificado
            ];
        });

        $data['total_avistamientos'] = $reporte->avistamientos->count();

        return $data;
    }
}