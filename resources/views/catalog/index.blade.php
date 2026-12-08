@extends('layouts.app')
@section('content')
<section class="section">
    <div class="eyebrow">Catálogo</div>
    <h1>Elegí tu cafeto</h1>
    <p class="lead">Adoptá un cafeto de 60 días con membresía mensual o elegí una opción de venta inmediata.</p>
    <div class="grid-2">
        @foreach($categories as $category)
            <div class="card">
                <span class="pill">{{ $category->type === 'adoption' ? 'Adopción / Membresía' : 'Venta inmediata' }}</span>
                <h3 style="margin-top:12px">{{ $category->name }}</h3>
                <p class="muted">{{ $category->description }}</p>
                <p class="muted">{{ $category->products_count }} opción(es) disponible(s)</p>
                <a class="btn" href="{{ route('catalog.category', $category) }}">Ver opciones</a>
            </div>
        @endforeach
    </div>
</section>
@endsection
