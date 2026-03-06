<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'category' => fake()->randomElement(['Обезболивающие', 'Противовоспалительные', 'Спазмолитики', 'Для пищеварения', 'Простуда и грипп']),
            'price' => fake()->randomFloat(2, 50, 2000),
            'image' => null,
            'description' => fake()->sentence(),
        ];
    }
}
