<?php

namespace Database\Seeders;

use App\Models\Product;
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
        Product::create([
            'name' => 'Burger',
            'description' => 'Delicious burger with fresh ingredients',
            'price' => 2000, // ₱100.00
        ]);

        Product::create([
            'name' => 'Fries',
            'description' => 'Crispy fries with a side of dipping sauce',
            'price' => 1000, // ₱150.00
        ]);

        User::create([
            'name' => 'Jan Doe',
            'email' => 'jan@gmail.com',
            'password' => bcrypt('123'),
        ]);

    }
}
