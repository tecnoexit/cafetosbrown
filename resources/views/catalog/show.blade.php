@extends('layouts.app')
@section('content')
<section class="section">
    <a class="muted" href="{{ route('catalog.category', $product->category) }}">? {{ $product->category->name }}</a>
    <div class="grid-2" style="margin-top:18px">
        <div class="card">
            <span class="pill">{{ $product->category->type === 'adoption' ? 'Adopción / Membresía' : 'Venta inmediata' }}</span>
            <h1 style="margin-top:14px">{{ $product->name }}</h1>
            <p class="lead">{{ $product->description }}</p>
            <div class="price">${{ number_format($product->price_ars,0,',','.') }} <span class="muted" style="font-size:14px;font-weight:400">{{ $product->billing_period === 'monthly' ? '/ mes' : 'ARS' }}</span></div>
            <p class="muted">{{ \App\Models\Setting::get('prices_note','Precios en pesos argentinos (ARS). Sin impuestos.') }}</p>
            @auth
                <a class="btn" href="{{ route('checkout.product', $product) }}">{{ $product->billing_period === 'monthly' ? 'Adoptar / Iniciar membresía' : 'Comprar' }}</a>
            @else
                <div class="stack">
                    <a class="btn" href="{{ route('register') }}">Crear cuenta para continuar</a>
                    <a class="btn-outline" href="{{ route('login') }}">Ya tengo cuenta</a>
                </div>
            @endauth
        </div>
        <div class="card" style="background:#f3f7f1">
            <h3>Qué incluye</h3>
            <ul class="muted" style="font-family:Arial,sans-serif;line-height:1.9">
                @if($product->billing_period === 'monthly')
                    <li>Membresía mensual de adopción.</li>
                    <li>Asignación de cafeto cuando esté disponible.</li>
                    <li>Seguimiento de la planta (QR/enlace cuando se asigne).</li>
                    <li>Certificado PDF emitido por administración tras confirmar el pago.</li>
                    <li>Posibilidad de comprar tu cafeto más adelante.</li>
                @else
                    <li>Compra de producto/cafeto según disponibilidad.</li>
                    <li>Retiro a coordinar o envío.</li>
                    <li>Certificado/ficha digital emitido por administración tras confirmar el pago.</li>
                    <li>Acceso/QR de seguimiento cuando corresponda.</li>
                @endif
            </ul>
            <p class="muted">¿Dudas? <a href="{{ \App\Models\Setting::get('contact_whatsapp_link','https://wa.me/5491134494747') }}" target="_blank">Escribinos por WhatsApp</a>.</p>
        </div>
    </div>
</section>
@endsection
