<?php

namespace Database\Seeders;

use App\Models\Category;

class CategorySeeder extends DemoSeeder
{
    protected function seed(): void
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
