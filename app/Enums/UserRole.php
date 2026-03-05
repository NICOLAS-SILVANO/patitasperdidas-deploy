<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case SocioComercial = 'socio_comercial';
    case UsuarioBase = 'usuario_base';

    public function etiqueta(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Administrador',
            self::Admin => 'Administrador',
            self::SocioComercial => 'Socio Comercial',
            self::UsuarioBase => 'Ciudadano',
        };
    }

    public function esAdmin(): bool
    {
        return $this === self::Admin || $this === self::SuperAdmin;
    }

    public function esSuperAdmin(): bool
    {
        return $this === self::SuperAdmin;
    }

    public function esComercial(): bool
    {
        return $this === self::SocioComercial;
    }

    public function tieneDashboard(): bool
    {
        return $this !== self::UsuarioBase;
    }
}
