@extends('layouts.app')
@section('content')
<section class="section">
    <div class="eyebrow">Administración</div>
    <h1>Membresías</h1>
    <div class="stack" style="margin-bottom:18px">
        <a class="btn-outline" href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a class="btn-outline" href="{{ route('admin.orders.index') }}">Pedidos</a>
        <a class="btn-outline" href="{{ route('admin.payments.index') }}">Pagos</a>
        <a class="btn-outline" href="{{ route('admin.plants.index') }}">Plantas</a>
        <a class="btn-outline" href="{{ route('admin.settings.index') }}">Configuración</a>
    </div>
    <div class="card">
        <table>
            <thead><tr><th>#</th><th>Usuario</th><th>Producto</th><th>Estado</th><th>Planta</th><th>Vence</th><th>Asignar planta</th></tr></thead>
            <tbody>
            @forelse($memberships as $m)
                <tr>
                    <td>{{ $m->id }}</td>
                    <td>{{ $m->user->name }}<br><span class="muted">{{ $m->user->email }}</span></td>
                    <td>{{ $m->product?->name ?? '—' }}</td>
                    <td>{{ $m->status }}</td>
                    <td>
                        @if($m->plant)
                            <a href="{{ route('plants.show', $m->plant) }}">{{ $m->plant->code }}</a>
                        @else
                            <span style="color:#8a5b2f"><strong>Sin asignar</strong></span>
                        @endif
                    </td>
                    <td>{{ $m->next_due_at?->format('d/m/Y') ?? '—' }}</td>
                    <td>
                        @if(!$m->plant && in_array($m->status,['active','past_due']) && $availablePlants->count())
                            <form method="POST" action="{{ route('admin.memberships.assign',$m) }}" style="display:flex;gap:6px;align-items:center">
                                @csrf
                                <select name="plant_id" style="min-width:130px">
                                    @foreach($availablePlants as $pl)
                                        <option value="{{ $pl->id }}">{{ $pl->code }}</option>
                                    @endforeach
                                </select>
                                <button class="btn" type="submit">Asignar</button>
                            </form>
                        @elseif(!$m->plant && in_array($m->status,['active','past_due']))
                            <span class="muted">No hay plantas disponibles</span>
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="muted">Sin membresías.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div style="margin-top:12px">{{ $memberships->links() }}</div>
    </div>
</section>
@endsection
