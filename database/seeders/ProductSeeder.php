<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // Create 5 main categories with 2 subcategories each
        Category::factory(5)->create()->each(function($category) {
            Category::factory(2)->create(['parent_id' => $category->id]);
        });

        // Create 30+ products
        Product::factory(35)->create();
    }
}
