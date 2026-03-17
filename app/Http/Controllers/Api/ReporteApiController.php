<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reporte;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class ReporteApiController extends Controller
{
    /**
     * Obtener TODOS los reportes (activos e inactivos)
     */
    public function todos()
    {
        try {
            $reportes = Reporte::with(['usuario', 'mascota', 'fotos'])->get();

            return response()->json([
                'success' => true,
                'data' => $reportes,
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
            $query = Reporte::with(['usuario', 'mascota', 'fotos'])
                ->where('activo', true);

            // Filtro por tipo de mascota
            if ($request->has('tipo')) {
                $query->whereHas('mascota', function($q) use ($request) {
                    $q->where('tipo', $request->tipo);
                });
            }

            // Filtro por ubicación
            if ($request->has('ubicacion')) {
                $query->where('ubicacion', 'like', '%' . $request->ubicacion . '%');
            }

            // Búsqueda por nombre o descripción
            if ($request->has('busqueda')) {
                $busqueda = $request->busqueda;
                $query->where(function($q) use ($busqueda) {
                    $q->where('descripcion', 'like', '%' . $busqueda . '%')
                      ->orWhereHas('mascota', function($subq) use ($busqueda) {
                          $subq->where('nombre', 'like', '%' . $busqueda . '%');
                      });
                });
            }

            // Ordenar por fecha (más recientes primero)
            $query->orderBy('created_at', 'desc');

            // Paginación
            $reportes = $query->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $reportes,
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
     * Registrar un nuevo reporte
     */
    public function store(Request $request)
    {
        try {
            // Validar los datos de entrada
            $validator = Validator::make($request->all(), [
                'usuario_id' => 'required|exists:usuarios,id',
                'mascota_id' => 'required|exists:mascotas,id',
                'ubicacion' => 'required|string|max:255',
                'latitud' => 'nullable|numeric',
                'longitud' => 'nullable|numeric',
                'descripcion' => 'nullable|string',
                'fecha_perdida' => 'required|date',
                'telefono_contacto' => 'required|string|max:20',
                'email_contacto' => 'required|email|max:255',
                'fotos' => 'nullable|array',
                'fotos.*' => 'image|mimes:jpeg,png,jpg|max:2048'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Error de validación'
                ], Response::HTTP_BAD_REQUEST);
            }

            // Crear el reporte
            $reporte = Reporte::create([
                'usuario_id' => $request->usuario_id,
                'mascota_id' => $request->mascota_id,
                'ubicacion' => $request->ubicacion,
                'latitud' => $request->latitud,
                'longitud' => $request->longitud,
                'descripcion' => $request->descripcion,
                'fecha_perdida' => $request->fecha_perdida,
                'telefono_contacto' => $request->telefono_contacto,
                'email_contacto' => $request->email_contacto,
                'activo' => true,
                'estado' => 'perdido'
            ]);

            // Procesar y guardar fotos si se enviaron
            if ($request->hasFile('fotos')) {
                foreach ($request->file('fotos') as $foto) {
                    $path = $foto->store('reportes/' . $reporte->id, 'public');

                    // Guardar referencia en la tabla de fotos
                    $reporte->fotos()->create([
                        'url' => $path,
                        'es_principal' => false
                    ]);
                }
            }

            // Cargar relaciones para la respuesta
            $reporte->load(['usuario', 'mascota', 'fotos']);

            return response()->json([
                'success' => true,
                'data' => $reporte,
                'message' => 'Reporte creado exitosamente'
            ], Response::HTTP_CREATED);

        } catch (\Exception $e) {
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
            $reporte = Reporte::with(['usuario', 'mascota', 'fotos', 'avistamientos'])
                ->find($id);

            if (!$reporte) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reporte no encontrado'
                ], Response::HTTP_NOT_FOUND);
            }

            return response()->json([
                'success' => true,
                'data' => $reporte,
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
            $reporte = Reporte::find($id);

            if (!$reporte) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reporte no encontrado'
                ], Response::HTTP_NOT_FOUND);
            }

            // Validar los datos
            $validator = Validator::make($request->all(), [
                'ubicacion' => 'sometimes|string|max:255',
                'latitud' => 'nullable|numeric',
                'longitud' => 'nullable|numeric',
                'descripcion' => 'nullable|string',
                'telefono_contacto' => 'sometimes|string|max:20',
                'email_contacto' => 'sometimes|email|max:255',
                'estado' => 'sometimes|in:perdido,encontrado,en_casa'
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
                'ubicacion', 'latitud', 'longitud', 'descripcion',
                'telefono_contacto', 'email_contacto', 'estado'
            ]));

            // Si el estado cambió a 'encontrado' o 'en_casa', desactivar el reporte
            if (in_array($request->estado, ['encontrado', 'en_casa'])) {
                $reporte->activo = false;
                $reporte->save();
            }

            return response()->json([
                'success' => true,
                'data' => $reporte->load(['usuario', 'mascota', 'fotos']),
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
     * Eliminar (desactivar) un reporte
     */
    public function destroy($id)
    {
        try {
            $reporte = Reporte::find($id);

            if (!$reporte) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reporte no encontrado'
                ], Response::HTTP_NOT_FOUND);
            }

            // Soft delete o desactivar
            $reporte->activo = false;
            $reporte->save();

            return response()->json([
                'success' => true,
                'message' => 'Reporte desactivado exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al desactivar el reporte',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}