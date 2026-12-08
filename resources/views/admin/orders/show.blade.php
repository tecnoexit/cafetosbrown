@extends('layouts.app')
@section('content')
<section class="section">
    <div class="eyebrow">Pedido #{{ $order->id }}</div>
    <h1>Detalle del pedido</h1>
    <a class="muted" href="{{ route('admin.orders.index') }}">? Volver</a>
    <div class="grid-2" style="margin-top:16px">
        <div class="card">
            <h3>Datos</h3>
            <p><strong>Usuario:</strong> {{ $order->user->name }} ({{ $order->user->email }})</p>
            <p><strong>Tipo:</strong> {{ $order->type }}</p>
            <p><strong>Estado:</strong> {{ $order->status }}</p>
            <p><strong>Producto:</strong> {{ $order->product?->name }}</p>
            <p><strong>Planta:</strong> {{ $order->plant?->code ?? $order->membership?->plant?->code ?? '—' }}</p>
            <p><strong>Subtotal:</strong> ${{ number_format($order->subtotal_ars,0,',','.') }}</p>
            <p><strong>Envío:</strong> ${{ number_format($order->shipping_ars,0,',','.') }}</p>
            <p class="price">Total: ${{ number_format($order->total_ars,0,',','.') }}</p>
        </div>
        <div class="card">
            <h3>Pagos</h3>
            @forelse($order->payments as $p)
                <div style="padding:10px 0;border-bottom:1px solid var(--line)">
                    <div><strong>#{{ $p->id }} {{ strtoupper($p->provider) }}</strong> — {{ $p->status }}</div>
                    <div class="muted">Monto ${{ number_format($p->amount_ars,0,',','.') }} · {{ $p->created_at->format('d/m/Y H:i') }}</div>
                    @if($p->receipt_path)<div class="muted">Comprobante: <a href="{{ route('admin.payments.receipt',$p) }}">Descargar</a></div>@endif
                    @if($p->admin_note)<div class="muted">Nota: {{ $p->admin_note }}</div>@endif
                    @if(in_array($p->status,['pending','submitted']))
                        <div class="stack" style="margin-top:8px">
                            <form method="POST" action="{{ route('admin.payments.confirm',$p) }}">@csrf<button class="btn" type="submit">Confirmar pago</button></form>
                            <form method="POST" action="{{ route('admin.payments.reject',$p) }}">@csrf<button class="btn-outline" type="submit">Rechazar</button></form>
                        </div>
                    @endif
                </div>
            @empty
                <p class="muted">Sin pagos.</p>
            @endforelse
        </div>
    </div>

    <div class="grid-2" style="margin-top:22px">
        <div class="card">
            <h3>Envío / retiro</h3>
            @if($order->shippingRequest)
                <p class="muted">{{ $order->shippingRequest->method === 'shipping' ? 'Envío' : 'Retiro' }} · {{ $order->shippingRequest->status }}</p>
                @if($order->shippingRequest->address_line)
                    <p class="muted">{{ $order->shippingRequest->recipient_name }} · {{ $order->shippingRequest->address_line }}, {{ $order->shippingRequest->city }}, {{ $order->shippingRequest->province }} ({{ $order->shippingRequest->postal_code }})</p>
                @endif
                <form method="POST" action="{{ route('admin.orders.shipping',$order) }}">
                    @csrf
                    <label>Estado</label>
                    <select name="status">
                        @foreach(['pending'=>'Pendiente','ready_for_pickup'=>'Listo para retiro','shipped'=>'Enviado','delivered'=>'Entregado','cancelled'=>'Cancelado'] as $k=>$v)
                            <option value="{{ $k }}" {{ $order->shippingRequest->status===$k?'selected':'' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                    <label>Tracking</label><input name="tracking_code" value="{{ $order->shippingRequest->tracking_code }}">
                    <label>Notas</label><textarea name="notes" rows="2">{{ $order->shippingRequest->notes }}</textarea>
                    <button class="btn-outline" type="submit" style="margin-top:8px">Actualizar</button>
                </form>
            @else
                <p class="muted">Sin solicitud de envío/retiro.</p>
            @endif
        </div>
        <div class="card">
            <h3>Certificado</h3>
            @if($order->certificate)
                <p class="muted">Emitido: {{ $order->certificate->certificate_number }} ({{ $order->certificate->type === 'adoption' ? 'Adopción' : 'Compra' }})</p>
                <div class="stack" style="margin-bottom:14px">
                    <a class="btn" href="{{ route('account.certificates.download',$order->certificate) }}">Descargar PDF</a>
                </div>
                @php
                    $shareLink = \Illuminate\Support\Facades\URL::temporarySignedRoute('certificates.download', now()->addDays(14), ['certificate' => $order->certificate->id]);
                    $digits = preg_replace('/\D/', '', (string) ($order->user->whatsapp ?: $order->user->phone));
                    if ($digits !== '' && strlen($digits) === 10) $digits = '549' . $digits;
                    elseif ($digits !== '' && strlen($digits) === 11 && !str_starts_with($digits, '54')) $digits = '54' . $digits;
                    $waText = 'Hola '.$order->user->name.'! Te comparto el certificado digital de tu cafeto en CafetosBrown: '.$shareLink;
                    $waLink = $digits ? 'https://wa.me/'.$digits.'?text='.rawurlencode($waText) : null;
                @endphp
                <h3 style="margin-top:8px">Enviar al comprador</h3>
                <label>Enlace temporal (válido 14 días)</label>
                <input readonly value="{{ $shareLink }}" onclick="this.select()">
                @if($waLink)
                    <div class="stack" style="margin-top:10px">
                        <a class="btn" style="background:#25d366" href="{{ $waLink }}" target="_blank" rel="noopener">Enviar por WhatsApp</a>
                        <a class="btn-outline" href="mailto:{{ $order->user->email }}?subject={{ rawurlencode('Tu certificado de CafetosBrown') }}&body={{ rawurlencode($waText) }}">Enviar por email</a>
                    </div>
                @else
                    <p class="muted">El comprador no tiene teléfono cargado; usá el enlace o el email ({{ $order->user->email }}).</p>
                @endif
                <p class="muted" style="margin-top:10px">El enlace descarga el PDF sin requerir cuenta; expira solo.</p>
            @elseif($order->status === 'paid')
                <p class="muted">El pago está confirmado. Podés emitir o regenerar el certificado PDF.</p>
                <form method="POST" action="{{ route('admin.orders.certificate',$order) }}">@csrf<button class="btn" type="submit">Emitir / regenerar certificado PDF</button></form>
            @else
                <p class="muted">El certificado se habilita cuando el pago está confirmado.</p>
            @endif
        </div>
    </div>
</section>
@endsection
