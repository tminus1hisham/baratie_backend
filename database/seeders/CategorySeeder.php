<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Keep your original categories
        $categories = [
            ['name' => 'Pastries',    'description' => 'pastries category.'],
            ['name' => 'Hot Drinks',  'description' => 'Hot drinks and chocolate.'],
            ['name' => 'Beverages',   'description' => 'Cold drink categories.'],
            ['name' => 'Food',        'description' => 'Main course food.'],

            // Add the ones used by your menu list
            ['name' => 'Snack',       'description' => 'Quick bites and sides.'],
            ['name' => 'Salad',       'description' => 'Fresh salad options.'],
            ['name' => 'Drinks',      'description' => 'Fresh juices, shakes, soft drinks.'],
            ['name' => 'Cocktails',   'description' => 'Mixed alcoholic cocktails.'],
            ['name' => 'Alcohol',     'description' => 'Beers, spirits, wines.'],
        ];

        foreach ($categories as $c) {
            Category::firstOrCreate(['name' => $c['name']], $c);
        }
    }
}
