@extends('layouts.app')
@section('content')
<section class="section">
    <div class="eyebrow">Administración</div>
    <h1>Plantas</h1>
    <div class="stack" style="margin-bottom:18px">
        <a class="btn-outline" href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a class="btn-outline" href="{{ route('admin.categories.index') }}">Categorías</a>
        <a class="btn-outline" href="{{ route('admin.products.index') }}">Productos</a>
        <a class="btn-outline" href="{{ route('admin.orders.index') }}">Pedidos</a>
        <a class="btn-outline" href="{{ route('admin.payments.index') }}">Pagos</a>
        <a class="btn-outline" href="{{ route('admin.memberships.index') }}">Membresías</a>
        <a class="btn-outline" href="{{ route('admin.settings.index') }}">Configuración</a>
    </div>
    <div class="grid-2">
        <div class="card">
            <h3>Nueva planta</h3>
            <form method="POST" action="{{ route('admin.plants.store') }}" enctype="multipart/form-data">
                @csrf
                <label>Código</label><input name="code" placeholder="CAF-0001" required>
                <label>Nombre</label><input name="name">
                <label>Variedad</label><input name="variety">
                <label>Categoría</label><select name="category_id"><option value="">—</option>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
                <label>Fecha germinación</label><input type="date" name="germination_date">
                <label>Descripción</label><textarea name="description" rows="2"></textarea>
                <label>Foto de la planta (JPG/PNG/WebP, máx 4MB)</label><input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp">
                <label>URL seguimiento</label><input name="tracking_url" placeholder="https://...">
                <label>Estado</label><select name="status"><option value="available">Disponible</option><option value="assigned">Adoptada/asignada</option><option value="sold">Vendida</option><option value="reserved">Reservada</option><option value="inactive">Inactiva</option></select>
                <div style="margin-top:14px"><button class="btn" type="submit">Crear planta</button></div>
            </form>

            <h3 style="margin-top:22px">Importar CSV</h3>
            <p class="muted">Columnas: code (obligatoria), name, variety, germination_date, description, tracking_url, tracking_code, status.</p>
            <form method="POST" action="{{ route('admin.plants.import') }}" enctype="multipart/form-data">
                @csrf
                <input type="file" name="csv" accept=".csv,.txt">
                <div style="margin-top:10px"><button class="btn-outline" type="submit">Importar</button></div>
            </form>
        </div>
        <div class="card">
            <h3>Listado ({{ $plants->total() }})</h3>
            @foreach($plants as $p)
                <form method="POST" action="{{ route('admin.plants.update',$p) }}" enctype="multipart/form-data" style="padding:12px 0;border-bottom:1px solid var(--line)">
                    @csrf @method('PUT')
                    <div class="muted">{{ $p->code }} · asignada a: {{ $p->assignedUser?->name ?? '—' }}</div>
                    <input type="hidden" name="category_id" value="{{ $p->category_id }}">
                    <input type="hidden" name="product_id" value="{{ $p->product_id }}">
                    <input type="hidden" name="variety" value="{{ $p->variety }}">
                    <input type="hidden" name="germination_date" value="{{ $p->germination_date?->format('Y-m-d') }}">
                    <input type="hidden" name="description" value="{{ $p->description }}">
                    <input type="hidden" name="tracking_code" value="{{ $p->tracking_code }}">
                    @if($p->photo_url)
                        <div style="margin:8px 0"><img src="{{ asset($p->photo_url) }}" alt="{{ $p->code }}" style="max-height:110px;border-radius:10px;border:1px solid var(--line)"></div>
                    @else
                        <p class="muted">Sin foto cargada</p>
                    @endif
                    <label>Cambiar / cargar foto (JPG/PNG/WebP, máx 4MB)</label><input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp">
                    <div class="form-grid">
                        <div><label>Código</label><input name="code" value="{{ $p->code }}"></div>
                        <div><label>Estado</label><select name="status">
                            @foreach(['available'=>'Disponible','assigned'=>'Adoptada/asignada','sold'=>'Vendida','reserved'=>'Reservada','inactive'=>'Inactiva'] as $k=>$v)
                                <option value="{{ $k }}" {{ $p->status===$k?'selected':'' }}>{{ $v }}</option>
                            @endforeach
                        </select></div>
                    </div>
                    <label>Nombre</label><input name="name" value="{{ $p->name }}">
                    <label>URL seguimiento</label><input name="tracking_url" value="{{ $p->tracking_url }}">
                    <button class="btn-outline" type="submit" style="margin-top:8px">Guardar</button>
                </form>
            @endforeach
            <div style="margin-top:12px">{{ $plants->links() }}</div>
        </div>
    </div>
</section>
@endsection
