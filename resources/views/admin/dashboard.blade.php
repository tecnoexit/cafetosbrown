@extends('layouts.app')
@section('content')
<section class="section">
    <div class="eyebrow">Panel administrativo</div>
    <h1>Dashboard</h1>
    <div class="stack" style="margin-bottom:18px">
        <a class="btn-outline" href="{{ route('admin.memberships.index') }}">Membresías</a>
    </div>
    <div class="grid-3">
        @foreach($stats as $label=>$value)
            <div class="card"><div class="muted">{{ str_replace('_',' ',ucfirst($label)) }}</div><div class="price">{{ $value }}</div></div>
        @endforeach
    </div>
    <div class="grid-2" style="margin-top:22px">
        <div class="card">
            <h3>Últimos pedidos</h3>
            <table><thead><tr><th>#</th><th>Usuario</th><th>Tipo</th><th>Total</th><th>Estado</th></tr></thead><tbody>
            @forelse($latestOrders as $o)
                <tr><td><a href="{{ route('admin.orders.show',$o) }}">{{ $o->id }}</a></td><td>{{ $o->user->name }}</td><td>{{ $o->type }}</td><td>${{ number_format($o->total_ars,0,',','.') }}</td><td>{{ $o->status }}</td></tr>
            @empty<tr><td colspan="5" class="muted">Sin pedidos.</td></tr>@endforelse
            </tbody></table>
        </div>
        <div class="card">
            <h3>Pagos pendientes</h3>
            <table><thead><tr><th>#</th><th>Pedido</th><th>Usuario</th><th>Estado</th><th></th></tr></thead><tbody>
            @forelse($pendingPayments as $p)
                <tr><td>{{ $p->id }}</td><td><a href="{{ route('admin.orders.show',$p->order) }}">{{ $p->order_id }}</a></td><td>{{ $p->order->user->name }}</td><td>{{ $p->status }}</td><td><a href="{{ route('admin.payments.index') }}">Revisar</a></td></tr>
            @empty<tr><td colspan="5" class="muted">No hay pagos pendientes.</td></tr>@endforelse
            </tbody></table>
        </div>
    </div>
</section>
@endsection
