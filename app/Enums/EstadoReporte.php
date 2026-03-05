<?php

namespace App\Enums;

enum EstadoReporte: string
{
    case Activo = 'activo';
    case Encontrado = 'encontrado';
    case Cerrado = 'cerrado';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Activo => 'Buscando Activamente',
            self::Encontrado => '¡Encontrada!',
            self::Cerrado => 'Caso Cerrado',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Activo => 'yellow',
            self::Encontrado => 'green',
            self::Cerrado => 'gray',
        };
    }

    public function estaActivo(): bool
    {
        return $this === self::Activo;
    }
}
