<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Product::factory(10)->create();

        // Product::create([
        //     "name" => "Iphone 18 pro max",
        //     "price" => 1000,
        //     "sale_price" => 800,
        //     "description" => "a very good phone",
        //     "image_path" => "https://2b.com.eg/media/catalog/category/Mobile_Phones.webp"
        // ]);

        // $categories = [
        //     ['name' => 'phone'],
        //     ['name' => 'electronics'],
        //     ['name' => 'headset'],
        //     ['name' => 'accessory'],
        //     ['name' => 'clothes'],
        //     ['name' => 'shoes'],
        // ];

        // foreach ($categories as $c) {
        //      Category::create($c);
        // }

    }
}
