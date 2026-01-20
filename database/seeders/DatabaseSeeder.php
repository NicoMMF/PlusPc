<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Lista fija de categorías PC
        $categories = [
            'Procesadores',
            'Tarjetas Gráficas',
            'Placas Base',
            'Memoria RAM',
            'Almacenamiento SSD',
            'Fuentes de Alimentación',
            'Cajas',
            'Refrigeración',
            'Monitores',
            'Periféricos',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate(
                ['slug' => Str::slug($name)],  // busca por slug único
                [
                    'name' => $name,
                    'description' => fake()->paragraph(3),
                    'image' => fake()->imageUrl(1200, 600, 'technics', true),
                ]
            );
        }

        // 100 productos fake (usarán las categorías existentes)
        Product::factory(100)->create();
    }
}
