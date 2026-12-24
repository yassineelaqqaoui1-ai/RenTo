<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Category;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'categorie' => 'Voitures',
                'nom' => 'Renault Clio 5',
                'description' => 'Voiture confortable et économique.',
                'caracteristiques' => 'Diesel, 5 places, climatisation',
                'prix_jour' => 300,
                'quantite_stock' => 3,
            ],
            [
                'categorie' => 'Motos',
                'nom' => 'Yamaha MT-07',
                'description' => 'Moto moderne et performante.',
                'caracteristiques' => '689 cm3, boîte manuelle',
                'prix_jour' => 250,
                'quantite_stock' => 2,
            ],
            [
                'categorie' => 'Informatique',
                'nom' => 'Dell Latitude 5420',
                'description' => 'Ordinateur portable professionnel.',
                'caracteristiques' => 'Intel Core i5, RAM 16 Go, SSD 512 Go',
                'prix_jour' => 100,
                'quantite_stock' => 5,
            ],
            [
                'categorie' => 'Outillage',
                'nom' => 'Perceuse Bosch',
                'description' => 'Perceuse électrique professionnelle.',
                'caracteristiques' => '18V, sans fil',
                'prix_jour' => 80,
                'quantite_stock' => 4,
            ],
            [
                'categorie' => 'Événementiel',
                'nom' => 'Projecteur Epson',
                'description' => 'Projecteur pour conférences.',
                'caracteristiques' => 'Full HD, HDMI',
                'prix_jour' => 200,
                'quantite_stock' => 3,
            ],
        ];

        foreach ($articles as $article) {

            $category = Category::where(
                'nom', $article['categorie']
            )->firstOrFail();

            unset($article['categorie']);

            $article['category_id'] = $category->id;
            $article['ville'] = 'Tanger';
            $article['etat'] = 'bon';
            $article['statut'] = 'disponible';

            Article::updateOrCreate(
                ['nom' => $article['nom']],
                $article
            );
        }
    }
}