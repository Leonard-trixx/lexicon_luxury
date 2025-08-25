<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       \App\Models\Category::insert([
        ['name' => 'Fashion', 'slug' => 'fashion'],
        ['name' => 'Electronics', 'slug' => 'electronics'],
        ['name' => 'Beauty', 'slug' => 'beauty'],
        ['name' => 'Beauty', 'slug' => 'beauty'],
    ]);
    }
}
