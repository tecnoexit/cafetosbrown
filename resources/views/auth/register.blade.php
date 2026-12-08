@extends('layouts.app')
@section('content')
<section class="section" style="max-width:760px">
    <div class="card">
        <div class="eyebrow">Cuenta</div>
        <h1>Crear cuenta</h1>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-grid">
                <div><label>Nombre y apellido</label><input name="name" value="{{ old('name') }}" required></div>
                <div><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
                <div><label>WhatsApp</label><input name="whatsapp" value="{{ old('whatsapp') }}" required></div>
                <div><label>Contraseña</label><input type="password" name="password" required></div>
                <div><label>Confirmar contraseña</label><input type="password" name="password_confirmation" required></div>
            </div>
            <div style="margin-top:18px" class="stack">
                <button class="btn" type="submit">Crear cuenta</button>
                <a class="btn-outline" href="{{ route('login') }}">Ya tengo cuenta</a>
            </div>
        </form>
    </div>
</section>
@endsection
