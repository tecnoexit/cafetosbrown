<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Membership;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Plant;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Usuario Demo',
                'phone' => '1134494747',
                'whatsapp' => '5491134494747',
                'password' => Hash::make('demo12345'),
                'role' => 'user',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $adoption = Category::where('slug', 'cafetos-60-dias')->first();
        $product = Product::where('billing_period', 'monthly')->first();
        if (!$adoption || !$product) {
            return;
        }

        $plant = Plant::updateOrCreate(
            ['code' => 'CAF-0001'],
            [
                'qr_token' => bin2hex(random_bytes(16)),
                'category_id' => $adoption->id,
                'product_id' => $product->id,
                'name' => 'Cafeto Demo',
                'variety' => 'Bourbon',
                'germination_date' => now()->subDays(60)->toDateString(),
                'description' => 'Planta de demostración del programa de adopción. Ideal para probar el panel, el seguimiento y el certificado.',
                'status' => 'assigned',
                'assigned_user_id' => $user->id,
            ]
        );

        $membership = Membership::updateOrCreate(
            ['user_id' => $user->id, 'plant_id' => $plant->id, 'status' => 'active'],
            [
                'product_id' => $product->id,
                'starts_at' => now()->subDays(5),
                'next_due_at' => now()->addDays(25),
                'monthly_price_ars' => 3000,
            ]
        );

        $order = Order::create([
            'user_id' => $user->id,
            'type' => 'membership',
            'status' => 'paid',
            'subtotal_ars' => 3000,
            'shipping_ars' => 0,
            'total_ars' => 3000,
            'delivery_method' => 'none',
            'plant_id' => $plant->id,
            'product_id' => $product->id,
            'membership_id' => $membership->id,
        ]);
        Payment::create([
            'order_id' => $order->id,
            'provider' => 'bank_transfer',
            'status' => 'approved',
            'amount_ars' => 3000,
            'paid_at' => now(),
            'confirmed_by' => User::where('role', 'admin')->first()?->id,
        ]);

        // Pedido pendiente de ejemplo para probar confirmación de pagos
        $pendingOrder = Order::create([
            'user_id' => $user->id,
            'type' => 'membership',
            'status' => 'pending',
            'subtotal_ars' => 3000,
            'shipping_ars' => 0,
            'total_ars' => 3000,
            'delivery_method' => 'none',
            'plant_id' => $plant->id,
            'product_id' => $product->id,
            'membership_id' => $membership->id,
        ]);
        Payment::create([
            'order_id' => $pendingOrder->id,
            'provider' => 'bank_transfer',
            'status' => 'submitted',
            'amount_ars' => 3000,
        ]);
    }
}
