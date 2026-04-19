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
            'content' => $this->faker->paragraphs(3, true),
            'is_published' => $this->faker->boolean(30),
        ];
    }

    public function published(): static
    {
        return $this->state(function () {
            return [
                'is_published' => true,
                'published_at' => now(),
            ];
        });
    }

    public function draft(): static
    {
        return $this->state(function () {
            return [
                'is_published' => false,
                'published_at' => null,
            ];
        });
    }
}
