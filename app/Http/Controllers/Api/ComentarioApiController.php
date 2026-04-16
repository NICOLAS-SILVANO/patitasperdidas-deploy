<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comentario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class ComentarioApiController extends Controller
{
    /**
     * GET /api/v1/comentarios
     * Obtener todos los comentarios
     */
    public function index()
    {
        $comentarios = Comentario::with('usuario')
            ->orderBy('created_at', 'desc')
            ->get();

        $data = $comentarios->map(function($comentario) {
            return [
                'id' => $comentario->id,
                'usuario' => $comentario->usuario->nombres . ' ' . $comentario->usuario->apellidos,
                'usuario_id' => $comentario->user_id,
                'comentario' => $comentario->comentario,
                'hace_cuanto' => $comentario->created_at->diffForHumans(),
                'created_at' => $comentario->created_at->toISOString(),
                'updated_at' => $comentario->updated_at->toISOString(),
                'es_propietario' => Auth::check() ? $comentario->user_id === Auth::id() : false,
                'puede_eliminar' => Auth::check() ? $comentario->puedeEliminar() : false,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data,
            'total' => $comentarios->count(),
            'message' => 'Comentarios obtenidos exitosamente'
        ]);
    }

    /**
     * POST /api/v1/comentarios
     * Crear un nuevo comentario
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Debes iniciar sesión para comentar'
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'comentario' => 'required|string|min:3|max:2000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
                'message' => 'Error de validación'
            ], 422);
        }

        $comentario = new Comentario();
        $comentario->user_id = Auth::id();
        $comentario->comentario = $request->comentario;
        $comentario->save();

        $comentario->load('usuario');

        $data = [
            'id' => $comentario->id,
            'usuario' => $comentario->usuario->nombres . ' ' . $comentario->usuario->apellidos,
            'usuario_id' => $comentario->user_id,
            'comentario' => $comentario->comentario,
            'hace_cuanto' => $comentario->created_at->diffForHumans(),
            'created_at' => $comentario->created_at->toISOString(),
            'updated_at' => $comentario->updated_at->toISOString(),
            'es_propietario' => true,
            'puede_eliminar' => true,
        ];

        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => 'Comentario publicado exitosamente'
        ], 201);
    }

    /**
     * GET /api/v1/comentarios/{id}
     * Obtener un comentario específico
     */
    public function show($id)
    {
        $comentario = Comentario::with('usuario')->find($id);

        if (!$comentario) {
            return response()->json([
                'success' => false,
                'message' => 'Comentario no encontrado'
            ], 404);
        }

        $data = [
            'id' => $comentario->id,
            'usuario' => $comentario->usuario->nombres . ' ' . $comentario->usuario->apellidos,
            'usuario_id' => $comentario->user_id,
            'comentario' => $comentario->comentario,
            'hace_cuanto' => $comentario->created_at->diffForHumans(),
            'created_at' => $comentario->created_at->toISOString(),
            'updated_at' => $comentario->updated_at->toISOString(),
            'es_propietario' => Auth::check() ? $comentario->user_id === Auth::id() : false,
            'puede_eliminar' => Auth::check() ? $comentario->puedeEliminar() : false,
        ];

        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => 'Comentario obtenido exitosamente'
        ]);
    }

    /**
     * PUT/PATCH /api/v1/comentarios/{id}
     * Actualizar un comentario (solo el dueño)
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Debes iniciar sesión para editar un comentario'
            ], 401);
        }

        $comentario = Comentario::find($id);

        if (!$comentario) {
            return response()->json([
                'success' => false,
                'message' => 'Comentario no encontrado'
            ], 404);
        }

        // Verificar que es el dueño del comentario
        if ($comentario->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permiso para editar este comentario'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'comentario' => 'required|string|min:3|max:2000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
                'message' => 'Error de validación'
            ], 422);
        }

        $comentario->comentario = $request->comentario;
        $comentario->save();

        $comentario->load('usuario');

        $data = [
            'id' => $comentario->id,
            'usuario' => $comentario->usuario->nombres . ' ' . $comentario->usuario->apellidos,
            'usuario_id' => $comentario->user_id,
            'comentario' => $comentario->comentario,
            'hace_cuanto' => $comentario->created_at->diffForHumans(),
            'created_at' => $comentario->created_at->toISOString(),
            'updated_at' => $comentario->updated_at->toISOString(),
            'es_propietario' => true,
            'puede_eliminar' => true,
        ];

        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => 'Comentario actualizado exitosamente'
        ]);
    }

    /**
     * DELETE /api/v1/comentarios/{id}
     * Eliminar un comentario (dueño o admin)
     */
    public function destroy($id)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Debes iniciar sesión para eliminar un comentario'
            ], 401);
        }

        $comentario = Comentario::find($id);

        if (!$comentario) {
            return response()->json([
                'success' => false,
                'message' => 'Comentario no encontrado'
            ], 404);
        }

        // Verificar permisos: dueño o admin
        $esAdmin = Auth::user()->is_admin ?? false;
        $esPropietario = $comentario->user_id === Auth::id();

        if (!$esPropietario && !$esAdmin) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permiso para eliminar este comentario'
            ], 403);
        }

        $comentario->delete();

        return response()->json([
            'success' => true,
            'message' => 'Comentario eliminado exitosamente'
        ]);
    }
}