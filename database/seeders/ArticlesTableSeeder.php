<?php

namespace Database\Seeders;

use App\Models\Articles\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArticlesTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('articles')->truncate();

        Article::factory()
            ->count(50)
            ->create();
    }
}
