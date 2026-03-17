<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Mascota;
use App\Models\ReportePerdida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ReporteController extends Controller
{
    /**
     * Crear un nuevo reporte de mascota perdida
     */
    public function store(Request $request)
    {
        try {
            // Validar los datos de entrada
            $validator = Validator::make($request->all(), [
                'mascota_id' => 'required|integer|exists:mascotas,id',
                'descripcion' => 'required|string|min:10|max:1000',
                'fecha_perdida' => 'required|date|before_or_equal:today',
                'lugar_descripcion' => 'required|string|max:255',
                'ciudad' => 'required|string|max:100',
                'ultima_ubicacion_vista' => 'required|string|max:255',
                'estado_provincia' => 'required|string|max:100',
                'latitud' => 'required|numeric|between:-90,90',
                'longitud' => 'required|numeric|between:-180,180',
                'telefono_contacto_emergencia' => 'required|string|max:20',
                'correo_contacto' => 'required|email|max:100',
                'recompensa' => 'nullable|numeric|min:0',
                'metodo_pago_recompensa' => 'nullable|string|max:255',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Buscar la mascota
            $mascota = Mascota::find($request->mascota_id);

            if (!$mascota) {
                return response()->json([
                    'success' => false,
                    'message' => 'La mascota no existe'
                ], 404);
            }

            // Verificar que el usuario es el dueño de la mascota
            if ($mascota->usuario_id != Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para reportar esta mascota'
                ], 403);
            }

            // Verificar que la mascota no tenga un reporte activo
            $reporteActivo = ReportePerdida::where('mascota_id', $request->mascota_id)
                ->where('estado_reporte', 'activo')
                ->first();

            if ($reporteActivo) {
                return response()->json([
                    'success' => false,
                    'message' => 'Esta mascota ya tiene un reporte activo'
                ], 400);
            }

            // Crear el reporte
            $reporte = ReportePerdida::create([
                'mascota_id' => $request->mascota_id,
                'usuario_id' => Auth::id(),
                'descripcion_momento' => $request->descripcion,
                'ultima_ubicacion_vista' => $request->ultima_ubicacion_vista,
                'latitud' => $request->latitud,
                'longitud' => $request->longitud,
                'ciudad' => $request->ciudad,
                'estado' => $request->estado_provincia,
                'fecha_perdida' => $request->fecha_perdida,
                'telefono_contacto_emergencia' => $request->telefono_contacto_emergencia,
                'email_contacto_emergencia' => $request->correo_contacto,
                'ofrece_recompensa' => ($request->recompensa ?? 0) > 0,
                'monto_recompensa' => $request->recompensa ?? 0,
                'metodo_pago_recompensa' => $request->metodo_pago_recompensa,
                'es_publico' => true,
                'estado_reporte' => 'activo',
            ]);

            // Actualizar estado de la mascota
            $mascota->estado_actual = 'perdida';
            $mascota->save();

            return response()->json([
                'success' => true,
                'data' => $reporte,
                'message' => 'Reporte de pérdida creado exitosamente'
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el reporte',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener todos los reportes activos (públicos)
     */
    public function index()
    {
        try {
            $reportes = ReportePerdida::with(['mascota' => function($query) {
                $query->select('id', 'nombre', 'foto_principal', 'especie', 'raza');
            }])
            ->where('es_publico', true)
            ->where('estado_reporte', 'activo')
            ->latest()
            ->paginate(20);

            return response()->json([
                'success' => true,
                'data' => $reportes,
                'message' => 'Reportes obtenidos exitosamente'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener reportes',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener un reporte específico
     */
    public function show($id)
    {
        try {
            $reporte = ReportePerdida::with(['mascota', 'fotos'])
                ->where('id', $id)
                ->where('es_publico', true)
                ->first();

            if (!$reporte) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reporte no encontrado'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $reporte,
                'message' => 'Reporte obtenido exitosamente'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el reporte',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Marcar mascota como recuperada
     */
    public function marcarRecuperada(Request $request, $id)
    {
        try {
            $reporte = ReportePerdida::find($id);

            if (!$reporte) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reporte no encontrado'
                ], 404);
            }

            // Verificar que el usuario es el dueño
            if ($reporte->usuario_id != Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para realizar esta acción'
                ], 403);
            }

            // Actualizar reporte
            $reporte->update([
                'estado_reporte' => 'resuelto',
                'fecha_resolucion' => now(),
            ]);

            // Actualizar mascota
            $mascota = Mascota::find($reporte->mascota_id);
            if ($mascota) {
                $mascota->estado_actual = 'registrada';
                $mascota->save();
            }

            return response()->json([
                'success' => true,
                'message' => 'Mascota marcada como recuperada exitosamente'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al marcar como recuperada',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}