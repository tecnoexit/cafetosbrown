@extends('layouts.app')
@section('content')
<section class="section">
    <div class="eyebrow">Administración</div>
    <h1>Categorías</h1>
    <div class="stack" style="margin-bottom:18px">
        <a class="btn-outline" href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a class="btn-outline" href="{{ route('admin.products.index') }}">Productos</a>
        <a class="btn-outline" href="{{ route('admin.orders.index') }}">Pedidos</a>
        <a class="btn-outline" href="{{ route('admin.payments.index') }}">Pagos</a>
        <a class="btn-outline" href="{{ route('admin.plants.index') }}">Plantas</a>
        <a class="btn-outline" href="{{ route('admin.settings.index') }}">Configuración</a>
    </div>
    <div class="grid-2">
        <div class="card">
            <h3>Nueva categoría</h3>
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <label>Nombre</label><input name="name" required>
                <label>Tipo</label><select name="type"><option value="immediate_sale">Venta inmediata</option><option value="adoption">Adopción / membresía</option></select>
                <label>Descripción</label><textarea name="description" rows="3"></textarea>
                <label>Orden</label><input type="number" name="sort_order" value="0">
                <label><input type="checkbox" name="is_active" value="1" checked style="width:auto"> Activa</label>
                <div style="margin-top:14px"><button class="btn" type="submit">Crear</button></div>
            </form>
        </div>
        <div class="card">
            <h3>Existente</h3>
            @foreach($categories as $c)
                <form method="POST" action="{{ route('admin.categories.update',$c) }}" style="padding:14px 0;border-bottom:1px solid var(--line)">
                    @csrf @method('PUT')
                    <label>Nombre</label><input name="name" value="{{ $c->name }}">
                    <label>Tipo</label><select name="type"><option value="immediate_sale" {{ $c->type==='immediate_sale'?'selected':'' }}>Venta inmediata</option><option value="adoption" {{ $c->type==='adoption'?'selected':'' }}>Adopción</option></select>
                    <label>Descripción</label><textarea name="description" rows="2">{{ $c->description }}</textarea>
                    <label><input type="checkbox" name="is_active" value="1" {{ $c->is_active?'checked':'' }} style="width:auto"> Activa</label>
                    <button class="btn-outline" type="submit" style="margin-top:8px">Guardar</button>
                </form>
            @endforeach
        </div>
    </div>
</section>
@endsection
