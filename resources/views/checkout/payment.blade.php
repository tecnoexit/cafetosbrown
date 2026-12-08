@extends('layouts.app')
@section('content')
<section class="section" style="max-width:980px">
    <h1>Pago del pedido #{{ $order->id }}</h1>
    <div class="grid-2">
        <div class="card">
            <h3>Resumen</h3>
            <p><strong>Tipo:</strong> {{ $order->type === 'membership' ? 'Membresía' : 'Compra' }}</p>
            <p><strong>Producto:</strong> {{ $order->product?->name ?? '-' }}</p>
            <p><strong>Estado pedido:</strong> {{ $order->status }}</p>
            <p><strong>Subtotal:</strong> ${{ number_format($order->subtotal_ars,0,',','.') }}</p>
            <p><strong>Envío:</strong> ${{ number_format($order->shipping_ars,0,',','.') }}</p>
            <p class="price">Total: ${{ number_format($order->total_ars,0,',','.') }}</p>
            <p class="muted">El pago se confirma manualmente por administración. No se considera pagado hasta su verificación.</p>

            @if($order->shippingRequest)
                <hr style="border:none;border-top:1px solid var(--line)">
                <p class="muted"><strong>Entrega:</strong> {{ $order->shippingRequest->method === 'shipping' ? 'Envío' : 'Retiro a coordinar' }} · Estado: {{ $order->shippingRequest->status }}</p>
            @endif
        </div>
        <div class="card">
            <h3>Datos para pagar</h3>
            <div class="notice">
                <strong>Transferencia bancaria</strong><br>
                CBU: {{ $settings['bank_cbu'] }}<br>
                Alias: {{ $settings['bank_alias'] }}<br>
                Titular: {{ $settings['bank_holder'] ?? 'A confirmar' }}
            </div>

            @if(!empty($settings['transfer_qr_image']))
                <div class="muted" style="margin:12px 0"><img src="{{ asset($settings['transfer_qr_image']) }}" alt="QR transferencia" style="max-height:180px;border-radius:10px"></div>
            @endif

            @if(!empty($settings['mercadopago_link']))
                <p><a class="btn" href="{{ $settings['mercadopago_link'] }}" target="_blank" rel="noopener">Pagar con Mercado Pago</a></p>
            @else
                <p class="muted">Link de Mercado Pago: será publicado por administración (configurable en panel admin).</p>
            @endif

            @if(!empty($settings['mercadopago_qr_image']))
                <div class="muted" style="margin:12px 0"><img src="{{ asset($settings['mercadopago_qr_image']) }}" alt="QR Mercado Pago" style="max-height:180px;border-radius:10px"></div>
            @endif

            <p class="muted">También podés coordinar por <a href="{{ $settings['whatsapp_link'] }}" target="_blank">WhatsApp</a> o <a href="mailto:{{ $settings['contact_email'] }}">email</a>.</p>

            <hr style="border:none;border-top:1px solid var(--line);margin:18px 0">
            <h3>Subir comprobante</h3>
            <form method="POST" action="{{ route('checkout.receipt', $order) }}" enctype="multipart/form-data">
                @csrf
                <label>Medio de pago usado</label>
                <select name="provider">
                    <option value="bank_transfer">Transferencia</option>
                    <option value="mercadopago">Mercado Pago</option>
                </select>
                <label>Referencia / comentario (opcional)</label>
                <input name="provider_ref" value="{{ old('provider_ref') }}">
                <label>Comprobante (JPG, PNG o PDF, máx 5MB)</label>
                <input type="file" name="receipt" accept=".jpg,.jpeg,.png,.pdf">
                <div style="margin-top:14px"><button class="btn" type="submit">Enviar comprobante</button></div>
            </form>

            @php $last = $order->payments->sortByDesc('id')->first(); @endphp
            @if($last)
                <p class="muted" style="margin-top:14px">Último pago registrado: <strong>{{ $last->status }}</strong> ({{ $last->provider }}) @if($last->receipt_path) · comprobante cargado @endif</p>
            @endif
        </div>
    </div>
</section>
@endsection
