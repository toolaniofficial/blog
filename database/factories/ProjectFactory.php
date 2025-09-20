<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $title = $this->faker->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . Str::random(5),
            'description' => $this->faker->paragraph(5),
            'image' => null, // later you can upload
            'url' => $this->faker->url(),
            'technologies' => implode(', ', $this->faker->randomElements([
                'Laravel', 'Vue.js', 'React', 'TailwindCSS', 'MySQL', 'Docker', 'Inertia.js'
            ], 3)),
        ];
    }
}
