<?php
// app/Http/Controllers/ComentarioController.php

namespace App\Http\Controllers;

use App\Models\Comentario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ComentarioController extends Controller
{
    /**
     * Mostrar todos los comentarios
     */
    public function index()
    {
        $comentarios = Comentario::with('usuario')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('comentarios.index', compact('comentarios'));
    }

    /**
     * Guardar un nuevo comentario
     */
    public function store(Request $request)
    {
        // Verificar que está logueado
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Debes iniciar sesión para comentar');
        }

        // Validar comentario
        $validator = Validator::make($request->all(), [
            'comentario' => 'required|string|min:3|max:2000'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Crear comentario
        $comentario = new Comentario();
        $comentario->user_id = auth()->id();
        $comentario->comentario = $request->comentario;
        $comentario->save();

        return redirect()->route('comentarios.index')
            ->with('success', '¡Comentario publicado exitosamente!');
    }

    /**
     * Mostrar formulario para editar un comentario
     */
    public function edit($id)
    {
        $comentario = Comentario::with('usuario')->findOrFail($id);

        // Solo el dueño puede editar
        if (!$comentario->esPropietario()) {
            abort(403, 'No tienes permiso para editar este comentario');
        }

        return view('comentarios.edit', compact('comentario'));
    }

    /**
     * Actualizar un comentario
     */
    public function update(Request $request, $id)
    {
        $comentario = Comentario::findOrFail($id);

        // Solo el dueño puede editar
        if (!$comentario->esPropietario()) {
            abort(403, 'No tienes permiso para editar este comentario');
        }

        $validator = Validator::make($request->all(), [
            'comentario' => 'required|string|min:3|max:2000'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $comentario->comentario = $request->comentario;
        $comentario->save();

        return redirect()->route('comentarios.index')
            ->with('success', 'Comentario actualizado correctamente');
    }

    /**
     * Eliminar un comentario
     */
    public function destroy($id)
    {
        $comentario = Comentario::findOrFail($id);

        // Verificar si el usuario puede eliminar este comentario
        if (!$comentario->puedeEliminar()) {
            abort(403, 'No tienes permiso para eliminar este comentario');
        }

        $comentario->delete();

        return redirect()->back()
            ->with('success', 'Comentario eliminado correctamente');
    }
}