<?php

namespace App\Enums;

enum TamanoMascota: string
{
    case MuyPequenio = 'muy_pequenio';
    case Pequenio = 'pequenio';
    case Mediano = 'mediano';
    case Grande = 'grande';
    case MuyGrande = 'muy_grande';

    public function etiqueta(): string
    {
        return match ($this) {
            self::MuyPequenio => 'Muy Pequeño',
            self::Pequenio => 'Pequeño',
            self::Mediano => 'Mediano',
            self::Grande => 'Grande',
            self::MuyGrande => 'Muy Grande',
        };
    }

    public function descripcion(): string
    {
        return match ($this) {
            self::MuyPequenio => 'Hasta 4 kg',
            self::Pequenio => '4-10 kg',
            self::Mediano => '10-25 kg',
            self::Grande => '25-45 kg',
            self::MuyGrande => 'Más de 45 kg',
        };
    }
}
