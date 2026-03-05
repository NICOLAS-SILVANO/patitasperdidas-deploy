<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuariosSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        Usuario::firstOrCreate(
            ['correo_electronico' => 'superadmin@patitasperdidas.com'],
            [
                'nombres' => 'Super',
                'apellidos' => 'Admin',
                'correo_electronico' => 'superadmin@patitasperdidas.com',
                'contrasena' => Hash::make('Admin123!'),
                'rol' => UserRole::SuperAdmin,
                'estado' => UserStatus::Activo,
                'correo_verificado' => true,
                'terminos_aceptados' => true,
                'terminos_aceptados_en' => now(),
            ]
        );

        // Admin de prueba
        Usuario::firstOrCreate(
            ['correo_electronico' => 'admin@patitasperdidas.com'],
            [
                'nombres' => 'Admin',
                'apellidos' => 'Prueba',
                'correo_electronico' => 'admin@patitasperdidas.com',
                'contrasena' => Hash::make('Admin123!'),
                'rol' => UserRole::Admin,
                'estado' => UserStatus::Activo,
                'correo_verificado' => true,
                'terminos_aceptados' => true,
                'terminos_aceptados_en' => now(),
            ]
        );

        // Usuario base de prueba
        Usuario::firstOrCreate(
            ['correo_electronico' => 'usuario@ejemplo.com'],
            [
                'nombres' => 'Usuario',
                'apellidos' => 'Prueba',
                'correo_electronico' => 'usuario@ejemplo.com',
                'contrasena' => Hash::make('Usuario123!'),
                'rol' => UserRole::UsuarioBase,
                'estado' => UserStatus::Activo,
                'correo_verificado' => true,
                'terminos_aceptados' => true,
                'terminos_aceptados_en' => now(),
            ]
        );
    }
}
