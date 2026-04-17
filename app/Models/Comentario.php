<?php
// app/Models/Comentario.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comentario extends Model
{
    protected $table = 'comentarios';

    protected $fillable = [
        'user_id',
        'comentario'
    ];

    // Relación con el usuario
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'user_id');
    }

    // Accesor para obtener el nombre completo del usuario
    public function getNombreUsuarioAttribute(): string
    {
        if ($this->usuario) {
            $nombres = $this->usuario->nombres ?? '';
            $apellidos = $this->usuario->apellidos ?? '';

            if ($nombres && $apellidos) {
                return $nombres . ' ' . $apellidos;
            }
            return $this->usuario->name ?? 'Usuario';
        }
        return 'Usuario desconocido';
    }

    // Verificar si el usuario actual es dueño del comentario
    public function esPropietario($userId = null): bool
    {
        $userId = $userId ?? auth()->id();
        return $this->user_id === $userId;
    }

    // Verificar si el usuario actual puede eliminar este comentario
    public function puedeEliminar($user = null): bool
    {
        $user = $user ?? auth()->user();
        if (!$user) return false;

        // Admin puede eliminar cualquier comentario
        if (isset($user->is_admin) && $user->is_admin) return true;

        // Usuario normal solo puede eliminar sus propios comentarios
        return $this->esPropietario($user->id);
    }
}