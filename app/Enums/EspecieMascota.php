<?php

namespace App\Enums;

enum EspecieMascota: string
{
    case Perro = 'perro';
    case Gato = 'gato';
    case Ave = 'ave';
    case Conejo = 'conejo';
    case Reptil = 'reptil';
    case Roedor = 'roedor';
    case Otro = 'otro';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Perro => 'Perro',
            self::Gato => 'Gato',
            self::Ave => 'Ave',
            self::Conejo => 'Conejo',
            self::Reptil => 'Reptil',
            self::Roedor => 'Roedor',
            self::Otro => 'Otro',
        };
    }

    public function icono(): string
    {
        return match ($this) {
            self::Perro => 'bi-paw',
            self::Gato => 'bi-heart',
            self::Ave => 'bi-feather',
            self::Conejo => 'bi-flower3',
            self::Reptil => 'bi-droplet-half',
            self::Roedor => 'bi-circle',
            self::Otro => 'bi-question-circle',
        };
    }
}
