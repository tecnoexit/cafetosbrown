<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120'],
            'type' => ['required','in:adoption,immediate_sale'],
            'description' => ['nullable','string'],
            'sort_order' => ['nullable','integer'],
            'is_active' => ['nullable'],
        ]);
        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(4));
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        Category::create($data);
        return back()->with('success','Categoría creada.');
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120'],
            'type' => ['required','in:adoption,immediate_sale'],
            'description' => ['nullable','string'],
            'sort_order' => ['nullable','integer'],
            'is_active' => ['nullable'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $category->update($data);
        return back()->with('success','Categoría actualizada.');
    }

    public function products()
    {
        $products = Product::with('category')->orderBy('category_id')->orderBy('name')->get();
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.categories.products', compact('products','categories'));
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required','exists:categories,id'],
            'name' => ['required','string','max:120'],
            'description' => ['nullable','string'],
            'price_ars' => ['required','numeric','min:0'],
            'billing_period' => ['required','in:one_time,monthly'],
            'stock_type' => ['required','in:individual,quantity'],
            'stock_qty' => ['nullable','integer','min:0'],
            'is_active' => ['nullable'],
        ]);
        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(4));
        $data['is_active'] = $request->boolean('is_active');
        $data['requires_plant_assignment'] = $data['billing_period'] === 'monthly';
        Product::create($data);
        return back()->with('success','Producto creado.');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id' => ['required','exists:categories,id'],
            'name' => ['required','string','max:120'],
            'description' => ['nullable','string'],
            'price_ars' => ['required','numeric','min:0'],
            'billing_period' => ['required','in:one_time,monthly'],
            'stock_type' => ['required','in:individual,quantity'],
            'stock_qty' => ['nullable','integer','min:0'],
            'is_active' => ['nullable'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $data['requires_plant_assignment'] = $data['billing_period'] === 'monthly';
        $product->update($data);
        return back()->with('success','Producto actualizado.');
    }
}
