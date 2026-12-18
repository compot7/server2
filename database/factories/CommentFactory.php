<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    public function definition()
    {
        return [
            'title' => $this->faker->sentence(3),
            'text' => $this->faker->text(),
            'article_id' => Article::inRandomOrder()->first()?->id ?? Article::factory(),
            'user_id' => User::inRandomOrder()->first()?->id ?? User::factory(),
            'accept' => true,
        ];
    }
}
