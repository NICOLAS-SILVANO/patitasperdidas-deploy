<?php

namespace App\Enums;

enum EstadoMascota: string
{
    case Registrada = 'registrada';
    case Perdida = 'perdida';
    case Encontrada = 'encontrada';
    case EnAdopcion = 'en_adopcion';
    case Adoptada = 'adoptada';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Registrada => 'En Casa',
            self::Perdida => 'Perdida',
            self::Encontrada => '¡Encontrada!',
            self::EnAdopcion => 'En Adopción',
            self::Adoptada => 'Adoptada',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Registrada => 'green',
            self::Perdida => 'red',
            self::Encontrada => 'green',
            self::EnAdopcion => 'blue',
            self::Adoptada => 'purple',
        };
    }

    public function icono(): string
    {
        return match ($this) {
            self::Registrada => '🏠',
            self::Perdida => '🔍',
            self::Encontrada => '✅',
            self::EnAdopcion => '💙',
            self::Adoptada => '🎉',
        };
    }
}
