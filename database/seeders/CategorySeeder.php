<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Categorías del catálogo de vehículos a control remoto.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Excavadoras', 'description' => 'Excavadoras a control remoto del catálogo por unidad.'],
            ['name' => 'Volquetas', 'description' => 'Volquetas y camiones mineros a control remoto.'],
            ['name' => 'Vehículos todoterreno', 'description' => 'Vehículos crawler y todoterreno a control remoto.'],
            ['name' => 'Camionetas RC', 'description' => 'Camionetas a control remoto.'],
            ['name' => 'Tráilers y remolques', 'description' => 'Semirremolques y tolvas compatibles con cabezales RC.'],
            ['name' => 'Maquinaria pesada', 'description' => 'Montacargas, bulldozers y cargadoras a control remoto.'],
            ['name' => 'Camiones', 'description' => 'Camiones tractor, de transporte y de bomberos a control remoto.'],
            ['name' => 'Grúas', 'description' => 'Grúas torre a control remoto.'],
            ['name' => 'Combos y promociones', 'description' => 'Combos por unidad publicados en el catálogo.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']],
            );
        }
    }
}
