<?php

namespace Database\Factories\Articles;

use App\Models\Articles\Article;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Article::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $tags = collect(['php', 'ruby', 'java', 'javascript', 'bash'])
            ->random(2)
            ->values()
            ->all();

        return [
            'title' => $this->faker->sentence(),
            'body' => $this->faker->text(),
            'tags' => $tags,
            'location_latitude' => $this->faker->latitude,
            'location_longitude' => $this->faker->longitude,
        ];
    }
}
