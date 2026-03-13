<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriasSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Alimento', 'tipo' => 'producto', 'icono' => 'bi-basket', 'activa' => 1],
            ['nombre' => 'Accesorios', 'tipo' => 'producto', 'icono' => 'bi-gem', 'activa' => 1],
            ['nombre' => 'Medicamentos', 'tipo' => 'producto', 'icono' => 'bi-capsule', 'activa' => 1],
            ['nombre' => 'Higiene', 'tipo' => 'ambos', 'icono' => 'bi-droplet', 'activa' => 1],
            ['nombre' => 'Veterinaria', 'tipo' => 'servicio', 'icono' => 'bi-hospital', 'activa' => 1],
            ['nombre' => 'Adiestramiento', 'tipo' => 'servicio', 'icono' => 'bi-award', 'activa' => 1],
            ['nombre' => 'Hospedaje', 'tipo' => 'servicio', 'icono' => 'bi-house-heart', 'activa' => 1],
            ['nombre' => 'Transporte', 'tipo' => 'servicio', 'icono' => 'bi-truck', 'activa' => 1],
            ['nombre' => 'Fotografía', 'tipo' => 'servicio', 'icono' => 'bi-camera', 'activa' => 1],
            ['nombre' => 'Juguetes', 'tipo' => 'producto', 'icono' => 'bi-joystick', 'activa' => 1],
        ];

        foreach ($categorias as $categoria) {
            Categoria::firstOrCreate(['nombre' => $categoria['nombre']], $categoria);
        }
    }
}
