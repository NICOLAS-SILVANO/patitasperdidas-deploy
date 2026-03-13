<?php

namespace App\Enums;

enum BusinessType: string
{
    case Veterinaria = 'veterinaria';
    case TiendaMascotas = 'tienda_mascotas';
    case Refugio = 'refugio';
    case Paseador = 'paseador';
    case HotelGuarderia = 'hotel_guarderia';
    case EsteticaCanina = 'estetica_canina';
    case Adiestramiento = 'adiestramiento';
    case Otro = 'otro';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Veterinaria => 'Veterinaria',
            self::TiendaMascotas => 'Tienda de Mascotas',
            self::Refugio => 'Refugio',
            self::Paseador => 'Paseador de Perros',
            self::HotelGuarderia => 'Hotel/Guardería',
            self::EsteticaCanina => 'Estética Canina',
            self::Adiestramiento => 'Adiestramiento',
            self::Otro => 'Otro',
        };
    }

    public function icono(): string
    {
        return match ($this) {
            self::Veterinaria => 'bi-hospital',
            self::TiendaMascotas => 'bi-shop',
            self::Refugio => 'bi-house-heart',
            self::Paseador => 'bi-person',
            self::HotelGuarderia => 'bi-building',
            self::EsteticaCanina => 'bi-scissors',
            self::Adiestramiento => 'bi-mortarboard',
            self::Otro => 'bi-grid',
        };
    }
}
