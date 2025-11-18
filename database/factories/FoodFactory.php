<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class FoodFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Ugali', 'Chicken', 'Fish', 'Fries', 'Kebab', 'Bread',
                'Uji', 'Milk', 'Bone-Soup', 'Beef',
            ]),
            'price' => fake()->randomFloat(2, 50, 35000),
            'description' => fake()->sentence(10),
            // Better: generate a safe code like FD + 5 uppercase chars
            'food_code' => 'FD' . Str::upper(Str::random(5)),
            // Adjust this to your actual number of categories (4 or 9)
            'category_id' => random_int(1, 9),
            'restaurant_id' => random_int(1, 5),
        ];
    }
}
