<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = $this->faker->sentence();

        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . Str::random(5),
            'excerpt' => $this->faker->sentence(20),
            'body' => $this->faker->paragraphs(5, true),
            'image' => null,
            'published_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
        ];
    }
}
