<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::active()->orderBy('sort_order')->with(['products' => fn($q) => $q->where('is_active', true)])->get();
        $settings = [
            'membership_price' => Setting::get('membership_price_ars', 3000),
            'purchase_price' => Setting::get('purchase_price_ars', 35000),
            'shipping_price' => Setting::get('shipping_price_ars', 25000),
            'whatsapp_link' => Setting::get('contact_whatsapp_link'),
            'instagram_url' => Setting::get('instagram_url'),
            'instagram_handle' => Setting::get('instagram_handle', '@cafetosbrown'),
        ];
        return view('home', compact('categories', 'settings'));
    }
}
