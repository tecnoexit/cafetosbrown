@extends('layouts.app')
@section('content')
<section class="section">
    <a class="muted" href="{{ route('catalog.index') }}">? Volver al catálogo</a>
    <div class="eyebrow" style="margin-top:14px">{{ $category->type === 'adoption' ? 'Membresía mensual' : 'Venta inmediata' }}</div>
    <h1>{{ $category->name }}</h1>
    <p class="lead">{{ $category->description }}</p>
    <div class="grid-3">
        @forelse($products as $product)
            <div class="card">
                <h3>{{ $product->name }}</h3>
                <p class="muted">{{ $product->description }}</p>
                <div class="price">${{ number_format($product->price_ars,0,',','.') }} <span class="muted" style="font-size:14px;font-weight:400">{{ $product->billing_period === 'monthly' ? '/ mes' : 'ARS' }}</span></div>
                <div class="stack">
                    <a class="btn" href="{{ route('catalog.show', $product) }}">Ver detalle</a>
                </div>
            </div>
        @empty
            <div class="card"><p class="muted">No hay productos disponibles en esta categoría por el momento.</p></div>
        @endforelse
    </div>
</section>
@endsection
