<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Shoes
        $shoes = Category::create(['name' => 'Shoes']);

        $footwear = Category::create([
            'name' => 'Footwear',
            'parent_id' => $shoes->id
        ]);

        Category::create([
            'name' => 'Formal Shoes',
            'parent_id' => $footwear->id
        ]);

        Category::create([
            'name' => 'Casual Shoes',
            'parent_id' => $footwear->id
        ]);

        // Electronics
        $electronics = Category::create(['name' => 'Electronics']);

        $mobiles = Category::create([
            'name' => 'Mobiles',
            'parent_id' => $electronics->id
        ]);

        Category::create([
            'name' => 'Smartphones',
            'parent_id' => $mobiles->id
        ]);

        Category::create([
            'name' => 'Feature Phones',
            'parent_id' => $mobiles->id
        ]);

        // Clothing
        $clothing = Category::create(['name' => 'Clothing']);

        $men = Category::create([
            'name' => 'Men',
            'parent_id' => $clothing->id
        ]);

        Category::create([
            'name' => 'Shirts',
            'parent_id' => $men->id
        ]);

        Category::create([
            'name' => 'Trousers',
            'parent_id' => $men->id
        ]);

        $women = Category::create([
            'name' => 'Women',
            'parent_id' => $clothing->id
        ]);

        Category::create([
            'name' => 'Dresses',
            'parent_id' => $women->id
        ]);

        Category::create([
            'name' => 'Skirts',
            'parent_id' => $women->id
        ]);
    }
}
