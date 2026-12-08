<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'CafetosBrown' }} - CafetosBrown</title>
    <meta name="description" content="Adoptá o comprá tu cafeto. Proyecto de café cultivado en Almirante Brown, Buenos Aires.">
    <style>
        :root{
            --bg:#f6f4ef; --paper:#fffdf9; --ink:#1f2a1f; --muted:#5f6d5f;
            --green:#2f5b3a; --green-2:#6b8f5e; --coffee:#7a4b2f; --line:#e6e0d6;
            --radius:16px; --shadow:0 10px 30px rgba(31,42,31,.08);
        }
        *{box-sizing:border-box}
        body{margin:0;font-family:Georgia,'Times New Roman',serif;color:var(--ink);background:linear-gradient(180deg,#f3f1ea 0%,#fbfaf6 100%);line-height:1.5}
        a{color:var(--green);text-decoration:none}
        img{max-width:100%;display:block}
        .wrap{max-width:1120px;margin:0 auto;padding:0 20px}
        .top{position:sticky;top:0;background:rgba(251,250,246,.94);backdrop-filter:blur(8px);border-bottom:1px solid var(--line);z-index:20}
        .nav{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:14px 0}
        .brand{display:flex;align-items:center;gap:12px;font-weight:700;color:var(--ink)}
        .brand img{width:52px;height:52px;object-fit:contain;border-radius:50%;background:#fff;border:1px solid var(--line)}
        .brand small{display:block;color:var(--muted);font-weight:400;font-size:12px;font-family:Arial,sans-serif}
        .menu{display:flex;gap:18px;align-items:center;flex-wrap:wrap;font-family:Arial,sans-serif;font-size:14px}
        .btn,.btn-outline,.btn-coffee{display:inline-block;padding:12px 20px;border-radius:999px;font-family:Arial,sans-serif;font-weight:700;font-size:14px;border:1px solid transparent;cursor:pointer}
        .btn{background:var(--green);color:#fff}.btn:hover{background:#24482f}
        .btn-outline{border-color:var(--green);color:var(--green);background:transparent}
        .btn-coffee{background:var(--coffee);color:#fff}
        .hero{padding:56px 0 24px}
        .hero-grid{display:grid;grid-template-columns:1.1fr .9fr;gap:32px;align-items:center}
        .eyebrow{font-family:Arial,sans-serif;text-transform:uppercase;letter-spacing:.12em;font-size:12px;color:var(--coffee);font-weight:700}
        h1{font-size:clamp(34px,5vw,58px);line-height:1.05;margin:10px 0 16px}
        h2{font-size:clamp(28px,4vw,40px);line-height:1.15;margin:0 0 14px}
        h3{margin:0 0 8px;font-size:24px}
        p.lead{font-size:19px;color:#3e4a3e;max-width:640px}
        .hero-card{background:var(--paper);border:1px solid var(--line);border-radius:24px;padding:18px;box-shadow:var(--shadow)}
        .hero-card img{border-radius:18px;width:100%;max-height:420px;object-fit:cover;background:#e9efe6}
        .section{padding:42px 0}
        .grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
        .grid-2{display:grid;grid-template-columns:repeat(2,1fr);gap:22px}
        .card{background:var(--paper);border:1px solid var(--line);border-radius:var(--radius);padding:24px;box-shadow:var(--shadow)}
        .muted{color:var(--muted);font-family:Arial,sans-serif;font-size:14px}
        .price{font-size:30px;color:var(--green);font-weight:700;margin:10px 0}
        .pill{display:inline-block;padding:6px 10px;border-radius:999px;background:#edf3ea;color:var(--green);font-family:Arial,sans-serif;font-size:12px;font-weight:700}
        .steps .card{padding:22px}
        .step-n{width:34px;height:34px;border-radius:50%;background:var(--green);color:#fff;display:flex;align-items:center;justify-content:center;font-family:Arial,sans-serif;font-weight:700;margin-bottom:12px}
        .footer{padding:36px 0 50px;border-top:1px solid var(--line);margin-top:20px;color:var(--muted);font-family:Arial,sans-serif;font-size:14px}
        .footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr;gap:24px}
        .notice{padding:14px 16px;border-radius:12px;background:#eef6ea;border:1px solid #d6e6cf;color:#2f5b3a;font-family:Arial,sans-serif;margin:16px 0}
        .error{padding:14px 16px;border-radius:12px;background:#fbefef;border:1px solid #f0d6d6;color:#8a2f2f;font-family:Arial,sans-serif;margin:16px 0}
        table{width:100%;border-collapse:collapse;font-family:Arial,sans-serif;font-size:14px}
        th,td{padding:10px 8px;border-bottom:1px solid var(--line);text-align:left;vertical-align:top}
        input,select,textarea{width:100%;padding:12px 14px;border-radius:10px;border:1px solid #d8d2c8;background:#fff;font:15px Arial,sans-serif}
        label{display:block;margin:10px 0 6px;font-family:Arial,sans-serif;font-size:14px;font-weight:700}
        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
        .admin-layout{display:grid;grid-template-columns:240px 1fr;gap:24px;padding:28px 0}
        .side{background:var(--paper);border:1px solid var(--line);border-radius:16px;padding:16px;height:fit-content}
        .side a{display:block;padding:10px 8px;border-radius:8px;font-family:Arial,sans-serif;font-size:14px}
        .side a:hover{background:#f1f5ee}
        .stack{display:flex;gap:10px;flex-wrap:wrap}
        .wa-float{position:fixed;right:20px;bottom:20px;width:60px;height:60px;border-radius:50%;background:#25d366;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 20px rgba(37,211,102,.45);z-index:100;transition:transform .15s ease}
        .wa-float:hover{transform:scale(1.08)}
        .wa-float svg{width:34px;height:34px;fill:#fff}
        @media (max-width:900px){.hero-grid,.grid-3,.grid-2,.footer-grid,.admin-layout,.form-grid{grid-template-columns:1fr}.menu{gap:12px}}
    </style>
</head>
<body>
<header class="top">
    <div class="wrap nav">
        <a class="brand" href="{{ route('home') }}">
            <img src="{{ asset('images/logo.jpeg') }}" alt="CafetosBrown">
            <span>CafetosBrown <small>Café en Almirante Brown</small></span>
        </a>
        <nav class="menu">
            <a href="{{ route('home') }}">Inicio</a>
            <a href="{{ route('catalog.index') }}">Catálogo</a>
            <a href="{{ route('home') }}#como-funciona">Cómo funciona</a>
            @auth
                <a href="{{ route('account.index') }}">Mi cuenta</a>
                @if(auth()->user()->isAdmin())<a href="{{ route('admin.dashboard') }}">Admin</a>@endif
                <form action="{{ route('logout') }}" method="POST" style="display:inline">@csrf<button class="btn-outline" type="submit">Salir</button></form>
            @else
                <a href="{{ route('login') }}">Ingresar</a>
                <a class="btn" href="{{ route('register') }}">Crear cuenta</a>
            @endauth
        </nav>
    </div>
</header>
<main class="wrap">
    @if(session('success'))<div class="notice">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="error"><ul style="margin:0;padding-left:18px">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    {{ $slot ?? '' }}
    @yield('content')
</main>
<footer class="footer">
    <div class="wrap footer-grid">
        <div>
            <strong style="color:var(--ink);font-size:18px">CafetosBrown</strong>
            <p>Proyecto de cultivo de café en Almirante Brown, Buenos Aires. Naturaleza, innovación y producción local.</p>
        </div>
        <div>
            <strong style="color:var(--ink)">Contacto</strong>
            <p><a href="mailto:{{ \App\Models\Setting::get('contact_email','tecnoexit@gmail.com') }}">{{ \App\Models\Setting::get('contact_email','tecnoexit@gmail.com') }}</a><br>
            <a href="{{ \App\Models\Setting::get('contact_whatsapp_link','https://wa.me/5491134494747') }}">WhatsApp {{ \App\Models\Setting::get('contact_whatsapp','1134494747') }}</a></p>
        </div>
        <div>
            <strong style="color:var(--ink)">Seguinos</strong>
            <p><a href="{{ \App\Models\Setting::get('instagram_url','https://www.instagram.com/cafetosbrown?knvt=ZjU2YWVzc3dnOHZn&utm_source=qr') }}" target="_blank" rel="noopener">{{ \App\Models\Setting::get('instagram_handle','@cafetosbrown') }}</a></p>
        </div>
    </div>
</footer>
<a class="wa-float" href="{{ \App\Models\Setting::get('contact_whatsapp_link','https://wa.me/5491134494747') }}" target="_blank" rel="noopener" aria-label="WhatsApp" title="Escribinos por WhatsApp">
    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.347-.347.52-.52.174-.174.232-.297.347-.495.115-.198.058-.372-.03-.52-.086-.149-.66-1.588-.905-2.176-.238-.57-.484-.484-.66-.484-.17 0-.364-.025-.558-.025-.193 0-.507.073-.773.372-.265.297-1.01.983-1.01 2.397 0 1.414 1.034 2.778 1.178 2.975.143.198 2.02 3.083 4.89 4.327.684.296 1.217.473 1.633.606.69.22 1.317.188 1.813.152.554-.04 1.707-.698 1.947-1.372.24-.674.24-1.252.167-1.372-.073-.12-.267-.194-.564-.343z"/>
        <path d="M12.05 0C5.495 0 .16 5.334.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.652a11.882 11.882 0 005.71 1.447h.005c6.554 0 11.89-5.335 11.893-11.893A11.82 11.82 0 0020.52 3.488 11.86 11.86 0 0012.05 0zm0 21.8h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.758.984 1.004-3.665-.235-.374a9.86 9.86 0 01-1.51-5.26c.002-5.455 4.437-9.884 9.896-9.884a9.82 9.82 0 016.988 2.896 9.825 9.825 0 012.893 6.994c-.003 5.455-4.437 9.884-9.884 9.884z"/>
    </svg>
</a>
</body>
</html>
