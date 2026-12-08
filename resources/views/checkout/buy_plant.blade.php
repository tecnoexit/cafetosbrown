@extends('layouts.app')
@section('content')
<section class="section" style="max-width:900px">
    <a class="muted" href="{{ route('account.index') }}">? Volver a mi cuenta</a>
    <h1 style="margin-top:10px">Comprar mi cafeto</h1>
    <div class="grid-2">
        <div class="card">
            <h3>Tu membresía</h3>
            <p><strong>Producto:</strong> {{ $membership->product?->name ?? 'Membresía' }}</p>
            <p><strong>Estado:</strong> {{ $membership->status }}</p>
            <p><strong>Planta:</strong> {{ $membership->plant?->code ?? 'Pendiente de asignación' }}</p>
            <p class="price">${{ number_format($settings['purchase_price'],0,',','.') }} <span class="muted" style="font-size:14px">ARS (compra definitiva)</span></p>
            <p class="muted">Envío: ${{ number_format($settings['shipping_price'],0,',','.') }} ({{ $settings['shipping_scope'] }}). Retiro: {{ $settings['pickup_info'] }}.</p>
        </div>
        <div class="card">
            <form method="POST" action="{{ route('checkout.buy_plant.store', $membership) }}">
                @csrf
                <label>Entrega</label>
                <select name="delivery_method" required>
                    <option value="pickup">Retiro a coordinar</option>
                    <option value="shipping">Envío (${{ number_format($settings['shipping_price'],0,',','.') }})</option>
                </select>
                <label>Nombre receptor</label><input name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}">
                <label>WhatsApp</label><input name="phone" value="{{ old('phone', auth()->user()->whatsapp) }}">
                <label>Dirección</label><input name="address_line" value="{{ old('address_line') }}">
                <div class="form-grid">
                    <div><label>Ciudad</label><input name="city" value="{{ old('city') }}"></div>
                    <div><label>Provincia</label><input name="province" value="{{ old('province') }}"></div>
                </div>
                <label>Código postal</label><input name="postal_code" value="{{ old('postal_code') }}">
                <label>Notas</label><textarea name="notes" rows="3">{{ old('notes') }}</textarea>
                <div style="margin-top:16px"><button class="btn" type="submit">Generar pedido de compra</button></div>
            </form>
        </div>
    </div>
</section>
@endsection
