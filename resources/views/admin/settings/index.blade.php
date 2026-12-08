@extends('layouts.app')
@section('content')
<section class="section">
    <div class="eyebrow">Configuración</div>
    <h1>Precios y datos comerciales</h1>
    <div class="stack" style="margin-bottom:18px">
        <a class="btn-outline" href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a class="btn-outline" href="{{ route('admin.orders.index') }}">Pedidos</a>
        <a class="btn-outline" href="{{ route('admin.payments.index') }}">Pagos</a>
        <a class="btn-outline" href="{{ route('admin.plants.index') }}">Plantas</a>
        <a class="btn-outline" href="{{ route('admin.categories.index') }}">Categorías</a>
        <a class="btn-outline" href="{{ route('admin.products.index') }}">Productos</a>
        <a class="btn-outline" href="{{ route('admin.users.index') }}">Usuarios</a>
        <a class="btn-outline" href="{{ route('admin.memberships.index') }}">Membresías</a>
    </div>
    <div class="card">
        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">
                <div><label>Nombre del sitio</label><input name="site_name" value="{{ old('site_name',$settings['site_name']) }}"></div>
                <div><label>Precio membresía mensual (ARS)</label><input type="number" step="0.01" name="membership_price_ars" value="{{ old('membership_price_ars',$settings['membership_price_ars']) }}" required></div>
                <div><label>Precio compra definitiva (ARS)</label><input type="number" step="0.01" name="purchase_price_ars" value="{{ old('purchase_price_ars',$settings['purchase_price_ars']) }}" required></div>
                <div><label>Precio envío (ARS)</label><input type="number" step="0.01" name="shipping_price_ars" value="{{ old('shipping_price_ars',$settings['shipping_price_ars']) }}" required></div>
                <div><label>Alcance de envío</label><input name="shipping_scope" value="{{ old('shipping_scope',$settings['shipping_scope']) }}"></div>
                <div><label>Retiro</label><input name="pickup_info" value="{{ old('pickup_info',$settings['pickup_info']) }}"></div>
                <div><label>Email contacto</label><input type="email" name="contact_email" value="{{ old('contact_email',$settings['contact_email']) }}"></div>
                <div><label>WhatsApp</label><input name="contact_whatsapp" value="{{ old('contact_whatsapp',$settings['contact_whatsapp']) }}"></div>
                <div><label>Link WhatsApp</label><input name="contact_whatsapp_link" value="{{ old('contact_whatsapp_link',$settings['contact_whatsapp_link']) }}"></div>
                <div><label>Instagram URL</label><input name="instagram_url" value="{{ old('instagram_url',$settings['instagram_url']) }}"></div>
                <div><label>Instagram handle</label><input name="instagram_handle" value="{{ old('instagram_handle',$settings['instagram_handle']) }}"></div>
                <div><label>CBU</label><input name="bank_cbu" value="{{ old('bank_cbu',$settings['bank_cbu']) }}"></div>
                <div><label>Alias</label><input name="bank_alias" value="{{ old('bank_alias',$settings['bank_alias']) }}"></div>
                <div><label>Titular</label><input name="bank_holder" value="{{ old('bank_holder',$settings['bank_holder']) }}"></div>
                <div style="grid-column:1/-1"><label>Link fijo Mercado Pago</label><input name="mercadopago_link" value="{{ old('mercadopago_link',$settings['mercadopago_link']) }}" placeholder="https://..."></div>
                <div><label>QR transferencia (imagen)</label><input type="file" name="transfer_qr_image" accept=".jpg,.jpeg,.png"></div>
                <div><label>QR Mercado Pago (imagen)</label><input type="file" name="mercadopago_qr_image" accept=".jpg,.jpeg,.png"></div>
                <div style="grid-column:1/-1"><label>Nota de precios</label><input name="prices_note" value="{{ old('prices_note',$settings['prices_note']) }}"></div>
            </div>
            <div style="margin-top:18px"><button class="btn" type="submit">Guardar configuración</button></div>
        </form>
    </div>
</section>
@endsection
