@extends('layouts.app')
@section('content')
<section class="section">
    <div class="eyebrow">Administración</div>
    <h1>Productos</h1>
    <div class="stack" style="margin-bottom:18px">
        <a class="btn-outline" href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a class="btn-outline" href="{{ route('admin.categories.index') }}">Categorías</a>
        <a class="btn-outline" href="{{ route('admin.orders.index') }}">Pedidos</a>
        <a class="btn-outline" href="{{ route('admin.payments.index') }}">Pagos</a>
        <a class="btn-outline" href="{{ route('admin.plants.index') }}">Plantas</a>
        <a class="btn-outline" href="{{ route('admin.settings.index') }}">Configuración</a>
    </div>
    <div class="grid-2">
        <div class="card">
            <h3>Nuevo producto</h3>
            <form method="POST" action="{{ route('admin.products.store') }}">
                @csrf
                <label>Categoría</label>
                <select name="category_id" required>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
                <label>Nombre</label><input name="name" required>
                <label>Descripción</label><textarea name="description" rows="3"></textarea>
                <label>Precio ARS</label><input type="number" step="0.01" name="price_ars" required>
                <label>Periodo</label><select name="billing_period"><option value="one_time">Pago único</option><option value="monthly">Mensual</option></select>
                <label>Tipo de stock</label><select name="stock_type"><option value="quantity">Cantidad</option><option value="individual">Individual (asignación)</option></select>
                <label>Stock</label><input type="number" name="stock_qty" value="10">
                <label><input type="checkbox" name="is_active" value="1" checked style="width:auto"> Activo</label>
                <div style="margin-top:14px"><button class="btn" type="submit">Crear</button></div>
            </form>
        </div>
        <div class="card">
            <h3>Listado</h3>
            @foreach($products as $p)
                <form method="POST" action="{{ route('admin.products.update',$p) }}" style="padding:14px 0;border-bottom:1px solid var(--line)">
                    @csrf @method('PUT')
                    <div class="muted">{{ $p->category?->name }}</div>
                    <label>Nombre</label><input name="name" value="{{ $p->name }}">
                    <label>Categoría</label><select name="category_id">@foreach($categories as $c)<option value="{{ $c->id }}" {{ $p->category_id===$c->id?'selected':'' }}>{{ $c->name }}</option>@endforeach</select>
                    <label>Descripción</label><textarea name="description" rows="2">{{ $p->description }}</textarea>
                    <div class="form-grid">
                        <div><label>Precio ARS</label><input type="number" step="0.01" name="price_ars" value="{{ $p->price_ars }}"></div>
                        <div><label>Periodo</label><select name="billing_period"><option value="one_time" {{ $p->billing_period==='one_time'?'selected':'' }}>Pago único</option><option value="monthly" {{ $p->billing_period==='monthly'?'selected':'' }}>Mensual</option></select></div>
                        <div><label>Tipo stock</label><select name="stock_type"><option value="quantity" {{ $p->stock_type==='quantity'?'selected':'' }}>Cantidad</option><option value="individual" {{ $p->stock_type==='individual'?'selected':'' }}>Individual</option></select></div>
                        <div><label>Stock</label><input type="number" name="stock_qty" value="{{ $p->stock_qty }}"></div>
                    </div>
                    <label><input type="checkbox" name="is_active" value="1" {{ $p->is_active?'checked':'' }} style="width:auto"> Activo</label>
                    <button class="btn-outline" type="submit" style="margin-top:8px">Guardar</button>
                </form>
            @endforeach
        </div>
    </div>
</section>
@endsection
