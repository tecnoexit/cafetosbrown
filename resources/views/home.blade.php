@extends('layouts.app')
@section('content')
<section class="hero">
    <div class="hero-grid">
        <div>
            <div class="eyebrow">Almirante Brown, Buenos Aires</div>
            <h1>Adoptá un cafeto. <br>Acompañá su historia.</h1>
            <p class="lead">CafetosBrown es un proyecto de cultivo de café en Buenos Aires. Podés adoptar un cafeto de 60 días con una membresía mensual o comprar tu planta para llevarte a casa una historia que empezó en nuestra tierra.</p>
            <div class="stack" style="margin-top:22px">
                <a class="btn" href="{{ route('catalog.index') }}">Ver catálogo</a>
                <a class="btn-outline" href="#como-funciona">Cómo funciona</a>
            </div>
            <p class="muted" style="margin-top:16px">Membresía desde ${{ number_format($settings['membership_price'],0,',','.') }}/mes · Compra definitiva ${{ number_format($settings['purchase_price'],0,',','.') }} · Precios en ARS, sin impuestos.</p>
        </div>
        <div class="hero-card">
            <img src="{{ asset('images/logo.jpeg') }}" alt="Logo CafetosBrown">
            <p class="muted" style="margin-top:12px;margin-bottom:0">Producción local, naturaleza e innovación. Un proyecto bonaerense que acerca el café desde la planta.</p>
        </div>
    </div>
</section>

<section class="section" id="como-funciona">
    <div class="eyebrow">Cómo funciona</div>
    <h2>Elegí tu forma de participar</h2>
    <div class="grid-3 steps">
        <div class="card"><div class="step-n">1</div><h3>Elegí tu cafeto</h3><p class="muted">Explorá el catálogo y seleccioná un cafeto de 60 días para adoptar o una planta disponible para compra inmediata.</p></div>
        <div class="card"><div class="step-n">2</div><h3>Activá tu membresía</h3><p class="muted">La adopción es mensual (${{ number_format($settings['membership_price'],0,',','.') }}). Te asignamos un cafeto y recibís seguimiento y certificado al confirmarse el pago.</p></div>
        <div class="card"><div class="step-n">3</div><h3>Compralo cuando quieras</h3><p class="muted">Si sos adoptante, podés comprar tu cafeto en cualquier momento. También hay opciones de venta inmediata. Coordinamos retiro o envío.</p></div>
    </div>
</section>

<section class="section">
    <div class="eyebrow">Catálogo</div>
    <h2>Nuestros cafetos</h2>
    <div class="grid-2">
        @foreach($categories as $category)
            <div class="card">
                <span class="pill">{{ $category->type === 'adoption' ? 'Membresía mensual' : 'Venta inmediata' }}</span>
                <h3 style="margin-top:12px">{{ $category->name }}</h3>
                <p class="muted">{{ $category->description }}</p>
                @php $product = $category->products->first(); @endphp
                @if($product)
                    <div class="price">${{ number_format($product->price_ars,0,',','.') }} <span class="muted" style="font-size:14px;font-weight:400">{{ $product->billing_period === 'monthly' ? '/ mes' : 'ARS' }}</span></div>
                @endif
                <a class="btn-outline" href="{{ route('catalog.category', $category) }}">Ver categoría</a>
            </div>
        @endforeach
    </div>
</section>

<section class="section">
    <div class="grid-2">
        <div class="card">
            <div class="eyebrow">El proyecto</div>
            <h2>Café con identidad bonaerense</h2>
            <p>Producir café en Buenos Aires es un desafío poco común. En CafetosBrown lo convertimos en una experiencia real: cada planta tiene su historia, su crecimiento y su persona detrás.</p>
            <p class="muted">Trabajamos con dedicación en Almirante Brown, combinando naturaleza, cuidado y una forma nueva de acercar el café a la comunidad.</p>
            <a class="btn-outline" href="{{ $settings['instagram_url'] }}" target="_blank" rel="noopener">Ver Instagram {{ $settings['instagram_handle'] }}</a>
        </div>
        <div class="card" style="background:#f1f6ee">
            <div class="eyebrow">Confianza y transparencia</div>
            <h3>Pago simple y confirmación manual</h3>
            <p class="muted">Podés pagar por transferencia bancaria o Mercado Pago. Subís tu comprobante y un administrador confirma el pago antes de marcar la operación como pagada.</p>
            <ul class="muted" style="font-family:Arial,sans-serif;line-height:1.9">
                <li>Precios en pesos argentinos (ARS), sin impuestos.</li>
                <li>Certificado PDF emitido por administración tras confirmar el pago.</li>
                <li>Seguimiento de tu planta mediante QR/enlace una vez asignado.</li>
                <li>Envío o retiro a coordinar.</li>
            </ul>
            <a class="btn" href="{{ $settings['whatsapp_link'] }}" target="_blank" rel="noopener">Consultar por WhatsApp</a>
        </div>
    </div>
</section>
@endsection
