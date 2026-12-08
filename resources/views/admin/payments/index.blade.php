@extends('layouts.app')
@section('content')
<section class="section">
    <div class="eyebrow">Administración</div>
    <h1>Pagos</h1>
    <div class="stack" style="margin-bottom:18px">
        <a class="btn-outline" href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a class="btn-outline" href="{{ route('admin.orders.index') }}">Pedidos</a>
        <a class="btn-outline" href="{{ route('admin.memberships.index') }}">Membresías</a>
        <a class="btn-outline" href="{{ route('admin.plants.index') }}">Plantas</a>
        <a class="btn-outline" href="{{ route('admin.settings.index') }}">Configuración</a>
    </div>
    <div class="card">
        <table>
            <thead><tr><th>#</th><th>Pedido</th><th>Usuario</th><th>Proveedor</th><th>Monto</th><th>Estado</th><th>Comprobante</th><th>Acciones</th></tr></thead>
            <tbody>
            @forelse($payments as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td><a href="{{ route('admin.orders.show',$p->order) }}">{{ $p->order_id }}</a></td>
                    <td>{{ $p->order->user->name }}</td>
                    <td>{{ $p->provider }}</td>
                    <td>${{ number_format($p->amount_ars,0,',','.') }}</td>
                    <td>{{ $p->status }}</td>
                    <td>@if($p->receipt_path)<a href="{{ route('admin.payments.receipt',$p) }}">Descargar</a>@else — @endif</td>
                    <td>
                        @if(in_array($p->status,['pending','submitted']))
                            <div class="stack">
                                <form method="POST" action="{{ route('admin.payments.confirm',$p) }}">@csrf<button class="btn" type="submit">Confirmar</button></form>
                                <form method="POST" action="{{ route('admin.payments.reject',$p) }}">@csrf<button class="btn-outline" type="submit">Rechazar</button></form>
                            </div>
                        @elseif($p->status === 'approved' && $p->order && !$p->order->certificate)
                            <form method="POST" action="{{ route('admin.orders.certificate',$p->order) }}">@csrf<button class="btn" type="submit">Emitir certificado</button></form>
                        @elseif($p->status === 'approved')
                            <a href="{{ route('account.certificates.download',$p->order->certificate) }}">Ver certificado</a>
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="muted">Sin pagos.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div style="margin-top:12px">{{ $payments->links() }}</div>
    </div>
</section>
@endsection
