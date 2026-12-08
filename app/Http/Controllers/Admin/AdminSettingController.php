<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminSettingController extends Controller
{
    public function index()
    {
        $keys = [
            'site_name','membership_price_ars','purchase_price_ars','shipping_price_ars','shipping_scope','pickup_info',
            'contact_email','contact_whatsapp','contact_whatsapp_link','instagram_url','instagram_handle',
            'bank_cbu','bank_alias','bank_holder','mercadopago_link','transfer_qr_image','mercadopago_qr_image','prices_note'
        ];
        $settings = [];
        foreach ($keys as $key) $settings[$key] = Setting::get($key, '');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'site_name' => ['nullable','string','max:120'],
            'membership_price_ars' => ['required','numeric','min:0'],
            'purchase_price_ars' => ['required','numeric','min:0'],
            'shipping_price_ars' => ['required','numeric','min:0'],
            'shipping_scope' => ['nullable','string','max:255'],
            'pickup_info' => ['nullable','string','max:255'],
            'contact_email' => ['nullable','email','max:190'],
            'contact_whatsapp' => ['nullable','string','max:30'],
            'contact_whatsapp_link' => ['nullable','string','max:255'],
            'instagram_url' => ['nullable','string','max:255'],
            'instagram_handle' => ['nullable','string','max:60'],
            'bank_cbu' => ['nullable','string','max:60'],
            'bank_alias' => ['nullable','string','max:60'],
            'bank_holder' => ['nullable','string','max:120'],
            'mercadopago_link' => ['nullable','string','max:500'],
            'prices_note' => ['nullable','string','max:255'],
        ]);

        foreach (['transfer_qr_image','mercadopago_qr_image'] as $key) {
            if ($request->hasFile($key)) {
                $path = $request->file($key)->store('payment-qr', 'public');
                Setting::set($key, 'storage/' . $path, 'string');
            }
        }

        $types = [
            'membership_price_ars'=>'decimal','purchase_price_ars'=>'decimal','shipping_price_ars'=>'decimal',
        ];
        foreach ($data as $key => $value) {
            Setting::set($key, $value ?? '', $types[$key] ?? 'string');
        }

        return back()->with('success', 'Configuración guardada.');
    }
}
