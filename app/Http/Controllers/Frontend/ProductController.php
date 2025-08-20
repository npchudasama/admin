<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'subcategory']);

        // Filter by category
        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        // Filter by subcategory
        if ($request->subcategory) {
            $query->where('subcategory_id', $request->subcategory);
        }

        $products = $query->latest()->paginate(12);

        // Get all categories with children for filter dropdown
        $categories = Category::whereNull('parent_id')->with('children')->get();

        return view('frontend.products.index', compact('products','categories'));
    }

    public function show(Product $product)
    {
        return view('frontend.products.show', compact('product'));
    }
}
