@extends('layouts.app')
@section('content')
<section class="section" style="max-width:980px">
    <a class="muted" href="{{ route('account.index') }}">? Volver a mi cuenta</a>
    <h1 style="margin-top:10px">Pedido #{{ $order->id }}</h1>
    <div class="grid-2">
        <div class="card">
            <h3>Detalle</h3>
            <p><strong>Tipo:</strong> {{ $order->type === 'membership' ? 'Membresía' : 'Compra' }}</p>
            <p><strong>Estado:</strong> {{ $order->status }}</p>
            <p><strong>Producto:</strong> {{ $order->product?->name ?? '-' }}</p>
            <p><strong>Planta:</strong> {{ $order->plant?->code ?? 'Pendiente de asignación' }}</p>
            <p><strong>Subtotal:</strong> ${{ number_format($order->subtotal_ars,0,',','.') }}</p>
            <p><strong>Envío:</strong> ${{ number_format($order->shipping_ars,0,',','.') }}</p>
            <p class="price">Total: ${{ number_format($order->total_ars,0,',','.') }}</p>
            @if($order->shippingRequest)
                <p class="muted"><strong>Entrega:</strong> {{ $order->shippingRequest->method === 'shipping' ? 'Envío' : 'Retiro a coordinar' }} ({{ $order->shippingRequest->status }})</p>
            @endif
            <div class="stack" style="margin-top:12px">
                <a class="btn-outline" href="{{ route('checkout.payment', $order) }}">Ver pago / subir comprobante</a>
            </div>
        </div>
        <div class="card">
            <h3>Pagos</h3>
            @forelse($order->payments as $p)
                <div style="padding:10px 0;border-bottom:1px solid var(--line)">
                    <div><strong>{{ strtoupper($p->provider) }}</strong> — {{ $p->status }}</div>
                    <div class="muted">Monto: ${{ number_format($p->amount_ars,0,',','.') }} · {{ $p->created_at->format('d/m/Y H:i') }}</div>
                    @if($p->paid_at)<div class="muted">Confirmado: {{ $p->paid_at->format('d/m/Y H:i') }}</div>@endif
                </div>
            @empty
                <p class="muted">No hay pagos registrados.</p>
            @endforelse

            <h3 style="margin-top:18px">Certificado</h3>
            @if($order->certificate)
                <p class="muted">Certificado {{ $order->certificate->certificate_number }} emitido.</p>
                <a class="btn" href="{{ route('account.certificates.download', $order->certificate) }}">Descargar certificado PDF</a>
            @else
                <p class="muted">El certificado será emitido por el administrador una vez confirmado el pago.</p>
            @endif
        </div>
    </div>
</section>
@endsection
