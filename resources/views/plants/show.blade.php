@extends('layouts.app')
@section('content')
<section class="section" style="max-width:980px">
    <div class="eyebrow">Ficha del cafeto</div>
    <h1>{{ $plant->name ?: $plant->code }}</h1>
    <p class="muted">{{ $plant->code }} @if($plant->variety) · {{ $plant->variety }} @endif · Estado: {{ $plant->status }}</p>
    <div class="grid-2">
        <div class="card">
            @if($plant->photo_url)
                <img src="{{ asset($plant->photo_url) }}" alt="Foto {{ $plant->code }}" style="border-radius:12px;margin-bottom:12px">
            @else
                <div style="background:#edf3ea;border-radius:12px;padding:60px 20px;text-align:center;color:#6b8f5e">
                    <strong>Fotografía en preparación</strong>
                    <p class="muted" style="margin-top:8px">El equipo de CafetosBrown subirá la foto de tu planta en breve.</p>
                </div>
            @endif
            <p class="muted" style="margin-bottom:0">Cada planta es única. Esta foto corresponde al cafeto {{ $plant->code }}.</p>
        </div>
        <div class="card">
            <h3>Información de tu planta</h3>
            <p><strong>Código:</strong> {{ $plant->code }}</p>
            <p><strong>Nombre:</strong> {{ $plant->name ?: '—' }}</p>
            <p><strong>Variedad:</strong> {{ $plant->variety ?: '—' }}</p>
            <p><strong>Fecha de germinación:</strong> {{ $plant->germination_date?->format('d/m/Y') ?? '—' }}</p>
            <p><strong>Descripción:</strong> {{ $plant->description ?: '—' }}</p>

            @if($isOwner)
                @if($plant->tracking_url)
                    <div class="notice"><strong>Seguimiento:</strong> <a href="{{ $plant->tracking_url }}" target="_blank" rel="noopener">Abrir sistema de seguimiento</a></div>
                @else
                    <div class="notice">El enlace de seguimiento se habilitará cuando esté disponible.</div>
                @endif
                <p class="muted">¿Dudas sobre tu planta? <a href="{{ \App\Models\Setting::get('contact_whatsapp_link','https://wa.me/5491134494747') }}" target="_blank">Escribinos por WhatsApp</a>.</p>
            @endif
        </div>
    </div>
</section>
@endsection
