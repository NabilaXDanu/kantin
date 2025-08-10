<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@moderncanteen.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create Categories
        $categories = [
            ['name' => 'Makanan', 'slug' => Str::slug('Makanan')],
            ['name' => 'Minuman', 'slug' => Str::slug('Minuman')],
            ['name' => 'Snack', 'slug' => Str::slug('Snack')],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Sample Products
        Product::create([
            'category_id' => 1,
            'name' => 'Nasi Goreng',
            'slug' => Str::slug('Nasi Goreng'),
            'description' => 'Nasi goreng spesial dengan telur dan ayam.',
            'price' => 25000,
            'image' => 'products/nasi-goreng.jpg',
            'is_available' => true,
        ]);

        Product::create([
            'category_id' => 2,
            'name' => 'Es Teh',
            'slug' => Str::slug('Es Teh'),
            'description' => 'Es teh segar dengan gula alami.',
            'price' => 5000,
            'image' => 'products/es-teh.jpg',
            'is_available' => true,
        ]);

        Product::create([
            'category_id' => 3,
            'name' => 'Keripik Kentang',
            'slug' => Str::slug('Keripik Kentang'),
            'description' => 'Keripik kentang renyah rasa original.',
            'price' => 10000,
            'image' => 'products/keripik-kentang.jpg',
            'is_available' => true,
        ]);
    }
}
