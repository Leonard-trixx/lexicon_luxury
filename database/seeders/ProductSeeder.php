<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Product::insert([
        [
            'name' => 'Smart Watch',
            'slug' => 'smart-watch',
            'description' => 'A modern smartwatch.',
            'price' => 150.00,
            'stock' => 20,
            'category_id' => 2,
            'image' => 'watch.jpg'
        ],
        [
            'name' => 'T-Shirt',
            'slug' => 't-shirt',
            'description' => 'Stylish cotton shirt.',
            'price' => 25.00,
            'stock' => 100,
            'category_id' => 1,
            'image' => 'shirt.jpg'
        ]
    ]);
    }
}
