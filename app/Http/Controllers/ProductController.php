<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categoryId = $request->query('category');
        $query = Product::with('category', 'tags')
            ->where('is_active', true)
            ->where('stock', '>', 0);

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories', 'categoryId'));
    }

    public function show(Product $product)
    {
        $product->load('category', 'tags');

        return view('products.show', compact('product'));
    }
}
