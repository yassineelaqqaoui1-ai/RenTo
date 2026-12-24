<?php

namespace Database\Seeders;

class DatabaseSeeder extends DemoSeeder
{
    protected function seed(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            ArticleSeeder::class,
            ArticleImageSeeder::class,
            LocationSeeder::class,
        ]);
    }
}
