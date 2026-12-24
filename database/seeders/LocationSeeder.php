<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;
use App\Models\User;
use App\Models\Article;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $client = User::where('email', 'client@rento.ma')
                      ->firstOrFail();

        $article = Article::where('nom', 'Renault Clio 5')
                          ->firstOrFail();

        Location::updateOrCreate(
            [
                'user_id' => $client->id,
                'article_id' => $article->id,
            ],
            [
                'date_debut' => today()->addDays(1),
                'date_fin' => today()->addDays(4),
                'quantite' => 1,
                'prix_jour' => $article->prix_jour,
                'prix_total' => $article->prix_jour * 3,
                'statut' => 'en_attente',
            ]
        );

        $article2 = Article::where('nom', 'Dell Latitude 5420')
                           ->firstOrFail();

        Location::updateOrCreate(
            [
                'user_id' => $client->id,
                'article_id' => $article2->id,
            ],
            [
                'date_debut' => today()->addDays(5),
                'date_fin' => today()->addDays(7),
                'quantite' => 1,
                'prix_jour' => $article2->prix_jour,
                'prix_total' => $article2->prix_jour * 2,
                'statut' => 'confirmee',
            ]
        );
    }
}