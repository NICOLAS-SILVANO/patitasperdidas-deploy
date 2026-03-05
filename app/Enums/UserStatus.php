<?php

namespace App\Enums;

enum UserStatus: string
{
    case Activo = 'activo';
    case Pendiente = 'pendiente';
    case Suspendido = 'suspendido';
    case Eliminado = 'eliminado';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Activo => 'Activo',
            self::Pendiente => 'Pendiente',
            self::Suspendido => 'Suspendido',
            self::Eliminado => 'Eliminado',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Activo => 'green',
            self::Pendiente => 'yellow',
            self::Suspendido => 'red',
            self::Eliminado => 'gray',
        };
    }

    public function puedeAcceder(): bool
    {
        return $this === self::Activo;
    }
}
