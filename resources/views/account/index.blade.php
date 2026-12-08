@extends('layouts.app')
@section('content')
<section class="section" style="max-width:980px">
    <div class="eyebrow">Mi cuenta</div>
    <h1>Hola, {{ $user->name }}</h1>
    <div class="grid-2">
        <div class="card">
            <h3>Mis membresías</h3>
            @forelse($memberships as $m)
                <div style="padding:12px 0;border-bottom:1px solid var(--line)">
                    <strong>{{ $m->product?->name ?? 'Membresía' }}</strong>
                    <div class="muted">Estado: {{ $m->status }} · Mensual: ${{ number_format($m->monthly_price_ars,0,',','.') }}</div>
                    @if($m->next_due_at)<div class="muted">Próximo vencimiento: {{ $m->next_due_at->format('d/m/Y') }}</div>@endif
                    @if($m->plant)
                        <div class="muted">Planta asignada: <a href="{{ route('plants.show', $m->plant) }}">{{ $m->plant->code }}</a></div>
                        @if($m->plant->photo_url)
                            <div style="margin:8px 0"><a href="{{ route('plants.show', $m->plant) }}"><img src="{{ asset($m->plant->photo_url) }}" alt="Foto {{ $m->plant->code }}" style="max-height:130px;border-radius:10px;border:1px solid var(--line)"></a></div>
                        @else
                            <div class="muted" style="margin:8px 0;background:#edf3ea;border-radius:10px;padding:14px">📷 La foto de tu planta la subirá el equipo de CafetosBrown en breve. <a href="{{ route('plants.show', $m->plant) }}">Ver ficha</a></div>
                        @endif
                        @if($m->plant->tracking_url)<div class="muted">Seguimiento: <a href="{{ $m->plant->tracking_url }}" target="_blank">Ver seguimiento</a></div>@endif
                    @else
                        <div class="muted">Planta asignada: pendiente de asignación por administración</div>
                    @endif
                    <div class="stack" style="margin-top:8px">
                        @if(in_array($m->status,['active','past_due']))
                            <form method="POST" action="{{ route('checkout.membership.renew',$m) }}">@csrf<button class="btn-outline" type="submit">Renovar membresía</button></form>
                            <a class="btn-outline" href="{{ route('checkout.buy_plant', $m) }}">Comprar mi cafeto</a>
                        @endif
                    </div>
                </div>
            @empty
                <p class="muted">Todavía no tenés membresías. <a href="{{ route('catalog.index') }}">Ver catálogo</a>.</p>
            @endforelse
        </div>
        <div class="card">
            <h3>Mis certificados</h3>
            @forelse($certificates as $c)
                <div style="padding:10px 0;border-bottom:1px solid var(--line)">
                    <strong>{{ $c->certificate_number }}</strong>
                    <div class="muted">{{ $c->type === 'adoption' ? 'Adopción' : 'Compra' }} · {{ $c->issued_at?->format('d/m/Y H:i') }}</div>
                    <a href="{{ route('account.certificates.download', $c) }}">Descargar PDF</a>
                </div>
            @empty
                <p class="muted">Aún no hay certificados emitidos. El administrador los emite luego de confirmar el pago.</p>
            @endforelse
        </div>
    </div>

    <div class="card" style="margin-top:22px">
        <h3>Mis pedidos</h3>
        <table>
            <thead><tr><th>#</th><th>Fecha</th><th>Tipo</th><th>Producto</th><th>Total</th><th>Estado</th><th></th></tr></thead>
            <tbody>
            @forelse($orders as $o)
                <tr>
                    <td>{{ $o->id }}</td>
                    <td>{{ $o->created_at->format('d/m/Y') }}</td>
                    <td>{{ $o->type === 'membership' ? 'Membresía' : 'Compra' }}</td>
                    <td>{{ $o->product?->name ?? '-' }}</td>
                    <td>${{ number_format($o->total_ars,0,',','.') }}</td>
                    <td>{{ $o->status }}</td>
                    <td><a href="{{ route('account.orders.show', $o) }}">Ver</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="muted">No tenés pedidos todavía.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
