<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoryProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create categories
        $electronics = \App\Models\Category::create([
            'name' => 'Electronics',
            'description' => 'Electronic devices and gadgets'
        ]);

        $clothing = \App\Models\Category::create([
            'name' => 'Clothing',
            'description' => 'Fashion and apparel'
        ]);

        // Create products
        \App\Models\Product::create([
            'name' => 'iPhone 15',
            'price' => 999.99,
            'category_id' => $electronics->id
        ]);

        \App\Models\Product::create([
            'name' => 'Samsung Galaxy',
            'price' => 899.99,
            'category_id' => $electronics->id
        ]);

        \App\Models\Product::create([
            'name' => 'T-Shirt',
            'price' => 29.99,
            'category_id' => $clothing->id
        ]);

        \App\Models\Product::create([
            'name' => 'Jeans',
            'price' => 79.99,
            'category_id' => $clothing->id
        ]);
    }
}
