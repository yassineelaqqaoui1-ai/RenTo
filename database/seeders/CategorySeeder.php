<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'nom' => 'Voitures',
                'description' => 'Location de voitures',
            ],
            [
                'nom' => 'Motos',
                'description' => 'Location de motos',
            ],
            [
                'nom' => 'Informatique',
                'description' => 'Location de matériel informatique',
            ],
            [
                'nom' => 'Outillage',
                'description' => 'Location de matériel et outils',
            ],
            [
                'nom' => 'Événementiel',
                'description' => 'Location de matériel événementiel',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['nom' => $category['nom']],
                ['description' => $category['description']]
            );
        }
    }
}