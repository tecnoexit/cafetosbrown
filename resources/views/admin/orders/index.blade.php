@extends('layouts.app')
@section('content')
<section class="section">
    <div class="eyebrow">Administración</div>
    <h1>Pedidos</h1>
    <div class="stack" style="margin-bottom:18px">
        <a class="btn-outline" href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a class="btn-outline" href="{{ route('admin.payments.index') }}">Pagos</a>
        <a class="btn-outline" href="{{ route('admin.memberships.index') }}">Membresías</a>
        <a class="btn-outline" href="{{ route('admin.plants.index') }}">Plantas</a>
        <a class="btn-outline" href="{{ route('admin.settings.index') }}">Configuración</a>
    </div>
    <div class="card">
        <table>
            <thead><tr><th>#</th><th>Fecha</th><th>Usuario</th><th>Tipo</th><th>Producto</th><th>Total</th><th>Pago</th><th>Estado</th><th>Cert.</th></tr></thead>
            <tbody>
            @forelse($orders as $o)
                <tr>
                    <td><a href="{{ route('admin.orders.show',$o) }}">{{ $o->id }}</a></td>
                    <td>{{ $o->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $o->user->name }}</td>
                    <td>{{ $o->type }}</td>
                    <td>{{ $o->product?->name }}</td>
                    <td>${{ number_format($o->total_ars,0,',','.') }}</td>
                    <td>{{ $o->latestPayment?->status }}</td>
                    <td>{{ $o->status }}</td>
                    <td>{{ $o->certificate? 'Sí' : 'No' }}</td>
                </tr>
            @empty
                <tr><td colspan="9" class="muted">Sin pedidos.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div style="margin-top:12px">{{ $orders->links() }}</div>
    </div>
</section>
@endsection
