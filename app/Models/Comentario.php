<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comentario extends Model
{
    protected $fillable = ['user_id', 'comentario'];

    // Relación con el usuario (corregido: User, no Usuario)
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'user_id');
    }

    // Accesor para obtener el nombre del usuario fácilmente
    public function getNombreUsuarioAttribute(): string
    {
        return $this->usuario?->name ?? 'Usuario desconocido';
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
        if ($user->is_admin) return true;

        // Usuario normal solo puede eliminar sus propios comentarios
        return $this->esPropietario($user->id);
    }
}