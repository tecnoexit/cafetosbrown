@extends('layouts.app')
@section('content')
<section class="section" style="max-width:560px">
    <div class="card">
        <div class="eyebrow">Cuenta</div>
        <h1>Ingresar</h1>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            <label>Contraseña</label>
            <input type="password" name="password" required>
            <label style="display:flex;gap:8px;align-items:center;font-weight:400;margin-top:14px"><input type="checkbox" name="remember" value="1" style="width:auto"> Recordarme</label>
            <div style="margin-top:18px" class="stack">
                <button class="btn" type="submit">Ingresar</button>
                <a class="btn-outline" href="{{ route('register') }}">Crear cuenta</a>
            </div>
        </form>
    </div>
</section>
@endsection
