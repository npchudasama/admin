<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;
use App\Models\Category;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        $category = Category::inRandomOrder()->first();
        $subcategory = null;

        if ($category && $category->children()->count()) {
            $subcategory = $category->children()->inRandomOrder()->first()->id;
        }

        return [
            'name' => ucfirst($this->faker->words(2, true)),
            'category_id' => $category ? $category->id : null,
            'subcategory_id' => $subcategory,
            'price' => $this->faker->numberBetween(100, 5000),
            // Use web placeholder image URL instead of local file
            'image' => 'https://picsum.photos/640/480?random=' . $this->faker->unique()->numberBetween(1, 1000),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
