<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Faker\Factory;
use App\Models\Article;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Factory::create('id_ID');
        foreach(range(1,50) as $item)
        {
            Article::create([
                'title' => $faker->sentence($nbWords = 6, $variableNbWords = true),
                'body' => $faker->sentence($nbWords = 30, $variableNbWords = true),
            ]);
        }
    }
}
