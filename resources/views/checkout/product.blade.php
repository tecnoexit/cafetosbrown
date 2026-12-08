@extends('layouts.app')
@section('content')
<section class="section" style="max-width:900px">
    <a class="muted" href="{{ route('catalog.show', $product) }}">? Volver</a>
    <h1 style="margin-top:10px">{{ $product->billing_period === 'monthly' ? 'Iniciar membresía' : 'Comprar' }}: {{ $product->name }}</h1>
    <div class="grid-2">
        <div class="card">
            <h3>Resumen</h3>
            <p><strong>Producto:</strong> {{ $product->name }}</p>
            <p><strong>Tipo:</strong> {{ $product->billing_period === 'monthly' ? 'Membresía mensual (adopción)' : 'Compra inmediata' }}</p>
            <p class="price">${{ number_format($product->price_ars,0,',','.') }} <span class="muted" style="font-size:14px">{{ $product->billing_period === 'monthly' ? '/ mes' : 'ARS' }}</span></p>
            @if($product->billing_period !== 'monthly')
                <p class="muted">Envío: ${{ number_format($settings['shipping_price'],0,',','.') }} ({{ $settings['shipping_scope'] }}). Retiro: {{ $settings['pickup_info'] }}</p>
            @endif
            <p class="muted">{{ \App\Models\Setting::get('prices_note') }}</p>
        </div>
        <div class="card">
            <form method="POST" action="{{ route('checkout.product.store', $product) }}">
                @csrf
                @if($product->billing_period !== 'monthly')
                    <label>Entrega</label>
                    <select name="delivery_method" required>
                        <option value="pickup" {{ old('delivery_method')==='pickup'?'selected':'' }}>Retiro a coordinar</option>
                        <option value="shipping" {{ old('delivery_method')==='shipping'?'selected':'' }}>Envío (${{ number_format($settings['shipping_price'],0,',','.') }})</option>
                    </select>
                    <label>Nombre receptor</label><input name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}">
                    <label>WhatsApp</label><input name="phone" value="{{ old('phone', auth()->user()->whatsapp) }}">
                    <div id="shipping-fields">
                        <label>Dirección</label><input name="address_line" value="{{ old('address_line') }}">
                        <div class="form-grid">
                            <div><label>Ciudad</label><input name="city" value="{{ old('city') }}"></div>
                            <div><label>Provincia</label><input name="province" value="{{ old('province') }}"></div>
                        </div>
                        <label>Código postal</label><input name="postal_code" value="{{ old('postal_code') }}">
                    </div>
                @else
                    <div class="notice">La membresía se activa cuando el administrador confirma el pago. La asignación del cafeto se realiza cuando haya planta disponible/cargada.</div>
                @endif
                <label>Notas (opcional)</label>
                <textarea name="notes" rows="3">{{ old('notes') }}</textarea>
                <div style="margin-top:16px">
                    <button class="btn" type="submit">Generar pedido y ver datos de pago</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
