<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriasSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Alimento', 'tipo' => 'producto', 'icono' => '🥩', 'activa' => 1],
            ['nombre' => 'Accesorios', 'tipo' => 'producto', 'icono' => '🎀', 'activa' => 1],
            ['nombre' => 'Medicamentos', 'tipo' => 'producto', 'icono' => '💊', 'activa' => 1],
            ['nombre' => 'Higiene', 'tipo' => 'ambos', 'icono' => '🛁', 'activa' => 1],
            ['nombre' => 'Veterinaria', 'tipo' => 'servicio', 'icono' => '🏥', 'activa' => 1],
            ['nombre' => 'Adiestramiento', 'tipo' => 'servicio', 'icono' => '🏋️', 'activa' => 1],
            ['nombre' => 'Hospedaje', 'tipo' => 'servicio', 'icono' => '🏠', 'activa' => 1],
            ['nombre' => 'Transporte', 'tipo' => 'servicio', 'icono' => '🚗', 'activa' => 1],
            ['nombre' => 'Fotografía', 'tipo' => 'servicio', 'icono' => '📷', 'activa' => 1],
            ['nombre' => 'Juguetes', 'tipo' => 'producto', 'icono' => '🎾', 'activa' => 1],
        ];

        foreach ($categorias as $categoria) {
            Categoria::firstOrCreate(['nombre' => $categoria['nombre']], $categoria);
        }
    }
}
