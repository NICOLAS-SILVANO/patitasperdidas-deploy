<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MascotaApiController extends Controller
{
    /**
     * Listar mascotas del usuario autenticado
     */
    public function index(Request $request)
    {
        try {
            $usuario = Auth::user();

            $mascotas = Mascota::where('usuario_id', $usuario->id_usuario)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $mascotas,
                'message' => 'Mascotas obtenidas exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las mascotas',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Registrar nueva mascota
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $validator = Validator::make($request->all(), [
                'nombre' => 'required|string|max:100',
                'especie' => 'required|string|in:perro,gato,otro',
                'raza' => 'nullable|string|max:100',
                'color_primario' => 'required|string|max:100',
                'color_secundario' => 'nullable|string|max:100',
                'sexo' => 'required|string|in:macho,hembra,desconocido',
                'edad' => 'nullable|string|in:cachorro,joven,adulto,senior',
                'tamaño' => 'nullable|string|in:pequeno,mediano,grande',
                'peso_aproximado' => 'nullable|numeric|min:0|max:100',
                'descripcion' => 'nullable|string|max:500',
                'tiene_collar' => 'nullable|boolean',
                'descripcion_collar' => 'nullable|string|max:255',
                'foto_principal' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Error de validación'
                ], Response::HTTP_BAD_REQUEST);
            }

            $usuario = Auth::user();

            // Crear la mascota con los campos del modelo
            $mascota = Mascota::create([
                'usuario_id' => $usuario->id_usuario,
                'nombre' => $request->nombre,
                'especie' => $request->especie,
                'raza' => $request->raza,
                'color_primario' => $request->color_primario,
                'color_secundario' => $request->color_secundario,
                'sexo' => $request->sexo,
                'edad' => $request->edad,
                'tamaño' => $request->tamaño,
                'peso_aproximado' => $request->peso_aproximado,
                'descripcion' => $request->descripcion,
                'tiene_collar' => $request->tiene_collar ?? false,
                'descripcion_collar' => $request->descripcion_collar,
                'estado_actual' => 'registrada' // Estado por defecto
            ]);

            // Procesar foto si se envió
            if ($request->hasFile('foto_principal')) {
                $path = $request->file('foto_principal')->store('mascotas/' . $mascota->id, 'public');
                $mascota->foto_principal = $path;
                $mascota->save();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => $mascota,
                'message' => 'Mascota registrada exitosamente'
            ], Response::HTTP_CREATED);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar la mascota',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Mostrar una mascota específica
     */
    public function show($id)
    {
        try {
            $usuario = Auth::user();

            $mascota = Mascota::where('id', $id)
                ->where('usuario_id', $usuario->id_usuario)
                ->first();

            if (!$mascota) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mascota no encontrada'
                ], Response::HTTP_NOT_FOUND);
            }

            return response()->json([
                'success' => true,
                'data' => $mascota,
                'message' => 'Mascota obtenida exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener la mascota',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Actualizar mascota
     */
    public function update(Request $request, $id)
    {
        try {
            $usuario = Auth::user();

            $mascota = Mascota::where('id', $id)
                ->where('usuario_id', $usuario->id_usuario)
                ->first();

            if (!$mascota) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mascota no encontrada'
                ], Response::HTTP_NOT_FOUND);
            }

            $validator = Validator::make($request->all(), [
                'nombre' => 'sometimes|string|max:100',
                'especie' => 'sometimes|string|in:perro,gato,otro',
                'raza' => 'nullable|string|max:100',
                'color_primario' => 'nullable|string|max:100',
                'color_secundario' => 'nullable|string|max:100',
                'sexo' => 'nullable|string|in:macho,hembra,desconocido',
                'edad' => 'nullable|string|in:cachorro,joven,adulto,senior',
                'tamaño' => 'nullable|string|in:pequeno,mediano,grande',
                'peso_aproximado' => 'nullable|numeric|min:0|max:100',
                'descripcion' => 'nullable|string|max:500',
                'tiene_collar' => 'nullable|boolean',
                'descripcion_collar' => 'nullable|string|max:255'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Error de validación'
                ], Response::HTTP_BAD_REQUEST);
            }

            $mascota->update($request->only([
                'nombre', 'especie', 'raza', 'color_primario', 'color_secundario',
                'sexo', 'edad', 'tamaño', 'peso_aproximado', 'descripcion',
                'tiene_collar', 'descripcion_collar'
            ]));

            return response()->json([
                'success' => true,
                'data' => $mascota,
                'message' => 'Mascota actualizada exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la mascota',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Subir foto de mascota
     */
    public function subirFoto(Request $request, $id)
    {
        try {
            $usuario = Auth::user();

            $mascota = Mascota::where('id', $id)
                ->where('usuario_id', $usuario->id_usuario)
                ->first();

            if (!$mascota) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mascota no encontrada'
                ], Response::HTTP_NOT_FOUND);
            }

            $validator = Validator::make($request->all(), [
                'foto_principal' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Error de validación'
                ], Response::HTTP_BAD_REQUEST);
            }

            // Eliminar foto anterior si existe
            if ($mascota->foto_principal) {
                \Storage::disk('public')->delete($mascota->foto_principal);
            }

            $path = $request->file('foto_principal')->store('mascotas/' . $mascota->id, 'public');
            $mascota->foto_principal = $path;
            $mascota->save();

            return response()->json([
                'success' => true,
                'data' => [
                    'foto_principal' => url('storage/' . $mascota->foto_principal)
                ],
                'message' => 'Foto de mascota actualizada exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al subir la foto',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Eliminar mascota
     */
    public function destroy($id)
    {
        try {
            $usuario = Auth::user();

            $mascota = Mascota::where('id', $id)
                ->where('usuario_id', $usuario->id_usuario)
                ->first();

            if (!$mascota) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mascota no encontrada'
                ], Response::HTTP_NOT_FOUND);
            }

            // Verificar si tiene reportes activos
            if ($mascota->reportesPerdidas()->where('estado_reporte', 'activo')->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede eliminar la mascota porque tiene reportes de pérdida activos'
                ], Response::HTTP_BAD_REQUEST);
            }

            // Eliminar foto si existe
            if ($mascota->foto_principal) {
                \Storage::disk('public')->delete($mascota->foto_principal);
            }

            $mascota->delete();

            return response()->json([
                'success' => true,
                'message' => 'Mascota eliminada exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la mascota',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}