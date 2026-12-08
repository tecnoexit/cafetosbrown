<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class CatalogController extends Controller
{
    public function index()
    {
        $categories = Category::active()->orderBy('sort_order')->withCount(['products' => fn($q) => $q->where('is_active', true)])->get();
        return view('catalog.index', compact('categories'));
    }

    public function category(Category $category)
    {
        abort_unless($category->is_active, 404);
        $products = $category->products()->where('is_active', true)->orderBy('price_ars')->get();
        return view('catalog.category', compact('category', 'products'));
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);
        $product->load('category');
        return view('catalog.show', compact('product'));
    }
}
