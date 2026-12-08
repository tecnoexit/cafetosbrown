<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL', 'tecnoexit@gmail.com');
        $adminPassword = env('ADMIN_PASSWORD', 'ChangeMeNow!2026');

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Administrador CafetosBrown',
                'phone' => '1134494747',
                'whatsapp' => '5491134494747',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $settings = [
            ['key' => 'site_name', 'value' => 'CafetosBrown', 'type' => 'string', 'description' => 'Nombre del sitio'],
            ['key' => 'site_tagline', 'value' => 'Café cultivado en Almirante Brown, Buenos Aires', 'type' => 'string', 'description' => 'Bajada del sitio'],
            ['key' => 'membership_price_ars', 'value' => '3000', 'type' => 'decimal', 'description' => 'Precio membresía mensual (ARS)'],
            ['key' => 'purchase_price_ars', 'value' => '35000', 'type' => 'decimal', 'description' => 'Precio compra definitiva (ARS)'],
            ['key' => 'shipping_price_ars', 'value' => '25000', 'type' => 'decimal', 'description' => 'Costo de envío (ARS)'],
            ['key' => 'shipping_scope', 'value' => 'CABA y alrededores (consultar)', 'type' => 'string', 'description' => 'Alcance de envío'],
            ['key' => 'pickup_info', 'value' => 'Punto de retiro a coordinar por WhatsApp o email.', 'type' => 'string', 'description' => 'Información de retiro'],
            ['key' => 'contact_email', 'value' => 'tecnoexit@gmail.com', 'type' => 'string', 'description' => 'Email de contacto'],
            ['key' => 'contact_whatsapp', 'value' => '1134494747', 'type' => 'string', 'description' => 'WhatsApp'],
            ['key' => 'contact_whatsapp_link', 'value' => 'https://wa.me/5491134494747', 'type' => 'string', 'description' => 'Link WhatsApp'],
            ['key' => 'instagram_url', 'value' => 'https://www.instagram.com/cafetosbrown?knvt=ZjU2YWVzc3dnOHZn&utm_source=qr', 'type' => 'string', 'description' => 'Instagram'],
            ['key' => 'instagram_handle', 'value' => '@cafetosbrown', 'type' => 'string', 'description' => 'Usuario Instagram'],
            ['key' => 'bank_cbu', 'value' => '0000076500000000180104', 'type' => 'string', 'description' => 'CBU'],
            ['key' => 'bank_alias', 'value' => 'aponce3.ppay', 'type' => 'string', 'description' => 'Alias'],
            ['key' => 'bank_holder', 'value' => 'TecnoExit', 'type' => 'string', 'description' => 'Titular'],
            ['key' => 'mercadopago_link', 'value' => env('MERCADOPAGO_LINK', ''), 'type' => 'string', 'description' => 'Link fijo de Mercado Pago'],
            ['key' => 'transfer_qr_image', 'value' => '', 'type' => 'string', 'description' => 'Ruta imagen QR transferencia (opcional)'],
            ['key' => 'mercadopago_qr_image', 'value' => '', 'type' => 'string', 'description' => 'Ruta imagen QR Mercado Pago (opcional)'],
            ['key' => 'currency', 'value' => 'ARS', 'type' => 'string', 'description' => 'Moneda'],
            ['key' => 'prices_note', 'value' => 'Precios en pesos argentinos (ARS). Sin impuestos.', 'type' => 'string', 'description' => 'Nota de precios'],
        ];
        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], $s);
        }

        $adoption = Category::updateOrCreate(
            ['slug' => 'cafetos-60-dias'],
            [
                'name' => 'Cafetos de 60 días',
                'type' => 'adoption',
                'description' => 'Adoptá un cafeto de 60 días. Tu membresía mensual acompaña su crecimiento y te da acceso al seguimiento de tu planta.',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        Product::updateOrCreate(
            ['slug' => 'membresia-cafeto-60-dias'],
            [
                'category_id' => $adoption->id,
                'name' => 'Membresía Cafeto 60 días',
                'description' => 'Membresía mensual de adopción. Incluye asignación de cafeto (cuando esté disponible), certificado digital y seguimiento. Si no renovás la membresía, podés comprar la planta.',
                'price_ars' => 3000,
                'billing_period' => 'monthly',
                'stock_type' => 'individual',
                'stock_qty' => null,
                'requires_plant_assignment' => true,
                'is_active' => true,
            ]
        );

        $immediate = [
            ['name' => 'Cafeto joven', 'slug' => 'cafeto-joven', 'price' => 35000, 'desc' => 'Cafeto joven listo para venta inmediata.'],
            ['name' => 'Cafeto en crecimiento', 'slug' => 'cafeto-en-crecimiento', 'price' => 70000, 'desc' => 'Cafeto en etapa de crecimiento, disponible para compra inmediata.'],
        ];

        foreach ($immediate as $i => $cat) {
            $c = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                [
                    'name' => $cat['name'],
                    'type' => 'immediate_sale',
                    'description' => $cat['desc'],
                    'is_active' => true,
                    'sort_order' => $i + 2,
                ]
            );
            Product::updateOrCreate(
                ['slug' => $cat['slug'] . '-producto'],
                [
                    'category_id' => $c->id,
                    'name' => $cat['name'],
                    'description' => $cat['desc'],
                    'price_ars' => $cat['price'],
                    'billing_period' => 'one_time',
                    'stock_type' => 'quantity',
                    'stock_qty' => 10,
                    'requires_plant_assignment' => false,
                    'is_active' => true,
                ]
            );
        }

        if (env('APP_ENV', 'local') !== 'production') {
            $this->call(DemoDataSeeder::class);
        }
    }
}
