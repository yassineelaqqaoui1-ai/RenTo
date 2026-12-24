<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleImage;

class ArticleImageSeeder extends DemoSeeder
{
    protected function seed(): void
    {
        $images = [
            'Renault Clio 5' => 'images/articles/clio5.jpg',
            'Yamaha MT-07' => 'images/articles/yamaha.jpg',
            'Dell Latitude 5420' => 'images/articles/dell.jpg',
            'Perceuse Bosch' => 'images/articles/bosch.jpg',
            'Projecteur Epson' => 'images/articles/epson.jpg',
        ];

        foreach ($images as $nom => $image) {

            $article = Article::where('nom', $nom)
                ->firstOrFail();

            ArticleImage::updateOrCreate(
                [
                    'article_id' => $article->id,
                    'image' => $image,
                ],
                [
                    'principale' => true,
                ]
            );
        }
    }
}
