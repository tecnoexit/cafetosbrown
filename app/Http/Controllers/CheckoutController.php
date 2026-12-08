<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Setting;
use App\Models\ShippingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function showProduct(Product $product)
    {
        abort_unless($product->is_active, 404);
        $product->load('category');
        $settings = $this->settings();
        return view('checkout.product', compact('product', 'settings'));
    }

    public function storeProduct(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);
        $isAdoption = $product->billing_period === 'monthly' || $product->category?->type === 'adoption';

        $rules = [
            'delivery_method' => [$isAdoption ? 'nullable' : 'required', 'in:pickup,shipping'],
            'recipient_name' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address_line' => ['nullable', 'string', 'max:190'],
            'city' => ['nullable', 'string', 'max:120'],
            'province' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
        $data = $request->validate($rules);

        if (!$isAdoption && $data['delivery_method'] === 'shipping') {
            $request->validate([
                'recipient_name' => ['required', 'string', 'max:120'],
                'address_line' => ['required', 'string', 'max:190'],
                'city' => ['required', 'string', 'max:120'],
                'province' => ['required', 'string', 'max:120'],
            ]);
        }

        $deliveryMethod = $isAdoption ? 'none' : ($data['delivery_method'] ?? 'pickup');
        $shipping = $deliveryMethod === 'shipping' ? (float) Setting::get('shipping_price_ars', 25000) : 0;
        $subtotal = (float) $product->price_ars;
        $total = $subtotal + $shipping;

        $user = $request->user();

        $order = DB::transaction(function () use ($user, $product, $isAdoption, $deliveryMethod, $shipping, $subtotal, $total, $data) {
            $membership = null;
            if ($isAdoption) {
                $membership = Membership::create([
                    'user_id' => $user->id,
                    'plant_id' => null,
                    'product_id' => $product->id,
                    'status' => 'pending_payment',
                    'monthly_price_ars' => $product->price_ars,
                ]);
            }

            $order = Order::create([
                'user_id' => $user->id,
                'type' => $isAdoption ? 'membership' : 'purchase',
                'status' => 'awaiting_payment',
                'subtotal_ars' => $subtotal,
                'shipping_ars' => $shipping,
                'total_ars' => $total,
                'delivery_method' => $deliveryMethod,
                'plant_id' => null,
                'product_id' => $product->id,
                'membership_id' => $membership?->id,
                'notes' => $data['notes'] ?? null,
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'plant_id' => null,
                'quantity' => 1,
                'unit_price_ars' => $subtotal,
                'total_ars' => $subtotal,
            ]);

            Payment::create([
                'order_id' => $order->id,
                'provider' => 'bank_transfer',
                'status' => 'pending',
                'amount_ars' => $total,
            ]);

            if (!$isAdoption) {
                ShippingRequest::create([
                    'order_id' => $order->id,
                    'user_id' => $user->id,
                    'plant_id' => null,
                    'method' => $deliveryMethod,
                    'status' => 'pending',
                    'recipient_name' => $data['recipient_name'] ?? $user->name,
                    'phone' => $data['phone'] ?? $user->phone,
                    'address_line' => $data['address_line'] ?? null,
                    'city' => $data['city'] ?? null,
                    'province' => $data['province'] ?? null,
                    'postal_code' => $data['postal_code'] ?? null,
                    'country' => 'AR',
                    'shipping_cost_ars' => $shipping,
                ]);
            }

            return $order;
        });

        return redirect()->route('checkout.payment', $order)->with('success', 'Pedido creado. Realizá el pago y subí el comprobante.');
    }

    public function showBuyPlant(Request $request, Membership $membership)
    {
        abort_unless($membership->user_id === $request->user()->id, 403);
        abort_unless(in_array($membership->status, ['active', 'past_due']), 400, 'La membresía debe estar activa para comprar la planta.');
        $membership->load(['plant', 'product']);
        $settings = $this->settings();
        return view('checkout.buy_plant', compact('membership', 'settings'));
    }

    public function storeBuyPlant(Request $request, Membership $membership)
    {
        abort_unless($membership->user_id === $request->user()->id, 403);
        abort_unless(in_array($membership->status, ['active', 'past_due']), 400, 'La membresía debe estar activa para comprar la planta.');
        $data = $request->validate([
            'delivery_method' => ['required', 'in:pickup,shipping'],
            'recipient_name' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address_line' => ['nullable', 'string', 'max:190'],
            'city' => ['nullable', 'string', 'max:120'],
            'province' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($data['delivery_method'] === 'shipping') {
            $request->validate([
                'recipient_name' => ['required', 'string', 'max:120'],
                'address_line' => ['required', 'string', 'max:190'],
                'city' => ['required', 'string', 'max:120'],
                'province' => ['required', 'string', 'max:120'],
            ]);
        }

        $shipping = $data['delivery_method'] === 'shipping' ? (float) Setting::get('shipping_price_ars', 25000) : 0;
        $subtotal = (float) Setting::get('purchase_price_ars', 35000);
        $total = $subtotal + $shipping;
        $user = $request->user();

        $order = DB::transaction(function () use ($user, $membership, $data, $shipping, $subtotal, $total) {
            $order = Order::create([
                'user_id' => $user->id,
                'type' => 'purchase',
                'status' => 'awaiting_payment',
                'subtotal_ars' => $subtotal,
                'shipping_ars' => $shipping,
                'total_ars' => $total,
                'delivery_method' => $data['delivery_method'],
                'plant_id' => $membership->plant_id,
                'product_id' => $membership->product_id,
                'membership_id' => $membership->id,
                'notes' => $data['notes'] ?? null,
            ]);
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $membership->product_id,
                'plant_id' => $membership->plant_id,
                'quantity' => 1,
                'unit_price_ars' => $subtotal,
                'total_ars' => $subtotal,
            ]);
            Payment::create([
                'order_id' => $order->id,
                'provider' => 'bank_transfer',
                'status' => 'pending',
                'amount_ars' => $total,
            ]);
            ShippingRequest::create([
                'order_id' => $order->id,
                'user_id' => $user->id,
                'plant_id' => $membership->plant_id,
                'method' => $data['delivery_method'],
                'status' => 'pending',
                'recipient_name' => $data['recipient_name'] ?? $user->name,
                'phone' => $data['phone'] ?? $user->phone,
                'address_line' => $data['address_line'] ?? null,
                'city' => $data['city'] ?? null,
                'province' => $data['province'] ?? null,
                'postal_code' => $data['postal_code'] ?? null,
                'country' => 'AR',
                'shipping_cost_ars' => $shipping,
            ]);
            return $order;
        });

        return redirect()->route('checkout.payment', $order)->with('success', 'Pedido de compra creado. Realizá el pago y subí el comprobante.');
    }

    public function renew(Request $request, Membership $membership)
    {
        abort_unless($membership->user_id === $request->user()->id, 403);
        abort_unless(in_array($membership->status, ['active', 'past_due']), 400, 'La membresía no se puede renovar en este estado.');
        $product = $membership->product;
        abort_unless($product, 400, 'La membresía no tiene producto asociado.');

        $order = DB::transaction(function () use ($request, $membership, $product) {
            $order = Order::create([
                'user_id' => $request->user()->id,
                'type' => 'membership',
                'status' => 'awaiting_payment',
                'subtotal_ars' => $membership->monthly_price_ars,
                'shipping_ars' => 0,
                'total_ars' => $membership->monthly_price_ars,
                'delivery_method' => 'none',
                'plant_id' => $membership->plant_id,
                'product_id' => $product->id,
                'membership_id' => $membership->id,
            ]);
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'plant_id' => $membership->plant_id,
                'quantity' => 1,
                'unit_price_ars' => $membership->monthly_price_ars,
                'total_ars' => $membership->monthly_price_ars,
            ]);
            Payment::create([
                'order_id' => $order->id,
                'provider' => 'bank_transfer',
                'status' => 'pending',
                'amount_ars' => $membership->monthly_price_ars,
            ]);
            return $order;
        });

        return redirect()->route('checkout.payment', $order)->with('success', 'Orden de renovación creada. Realizá el pago y subí el comprobante.');
    }

    public function payment(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id || $request->user()->isAdmin(), 403);
        $order->load(['product', 'plant', 'payments', 'shippingRequest', 'membership']);
        $settings = $this->settings();
        return view('checkout.payment', compact('order', 'settings'));
    }

    public function submitReceipt(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        $data = $request->validate([
            'provider' => ['required', 'in:bank_transfer,mercadopago'],
            'provider_ref' => ['nullable', 'string', 'max:120'],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        $payment = $order->payments()->latest()->first();
        if (!$payment) {
            $payment = Payment::create([
                'order_id' => $order->id,
                'provider' => $data['provider'],
                'status' => 'pending',
                'amount_ars' => $order->total_ars,
            ]);
        }

        $path = $payment->receipt_path;
        if ($request->hasFile('receipt')) {
            $path = $request->file('receipt')->store('receipts', 'local');
        }

        $payment->update([
            'provider' => $data['provider'],
            'provider_ref' => $data['provider_ref'] ?? $payment->provider_ref,
            'receipt_path' => $path,
            'status' => 'submitted',
        ]);

        if ($order->status === 'awaiting_payment') {
            $order->update(['status' => 'pending']);
        }

        return back()->with('success', 'Comprobante enviado. Un administrador verificará el pago antes de confirmarlo.');
    }

    private function settings(): array
    {
        return [
            'membership_price' => Setting::get('membership_price_ars', 3000),
            'purchase_price' => Setting::get('purchase_price_ars', 35000),
            'shipping_price' => Setting::get('shipping_price_ars', 25000),
            'shipping_scope' => Setting::get('shipping_scope', 'CABA y alrededores'),
            'pickup_info' => Setting::get('pickup_info', 'A coordinar'),
            'bank_cbu' => Setting::get('bank_cbu'),
            'bank_alias' => Setting::get('bank_alias'),
            'bank_holder' => Setting::get('bank_holder'),
            'mercadopago_link' => Setting::get('mercadopago_link'),
            'transfer_qr_image' => Setting::get('transfer_qr_image'),
            'mercadopago_qr_image' => Setting::get('mercadopago_qr_image'),
            'whatsapp_link' => Setting::get('contact_whatsapp_link'),
            'contact_email' => Setting::get('contact_email'),
        ];
    }
}
