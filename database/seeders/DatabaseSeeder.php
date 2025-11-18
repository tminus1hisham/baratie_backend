<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call(RoleSeeder::class);

        User::create([
        'name'=> 'Mario Luigi',
        'email'=> 'super@mario.com',
        'password'=>'12345678',
        'is_active'=>'1', 
        'role_id' => '1'
        ]);

        $this->call(CategorySeeder::class);
        $this->call(RestaurantSeeder::class);
        $this->call(FoodSeeder::class);
    }
}