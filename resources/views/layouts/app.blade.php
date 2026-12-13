<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RM Padang Minang Rasa')</title>
    <style>
        :root { --merah:#8B1A1A; --merah2:#a82525; --emas:#E8A317; --krem:#FFF8E7; --gelap:#2b1a12; }
        * { box-sizing:border-box; margin:0; padding:0; }
        body { font-family:'Segoe UI',Tahoma,sans-serif; background:var(--krem); color:var(--gelap); line-height:1.6; }
        a { color:var(--merah); text-decoration:none; }
        .container { max-width:1080px; margin:0 auto; padding:0 20px; }
        nav { background:var(--merah); color:#fff; position:sticky; top:0; z-index:10; box-shadow:0 2px 8px rgba(0,0,0,.25); }
        nav .container { display:flex; align-items:center; justify-content:space-between; height:64px; flex-wrap:wrap; }
        nav .brand { font-size:1.25rem; font-weight:700; color:var(--emas); }
        nav .links a { color:#fff; margin-left:20px; font-weight:500; }
        nav .links a:hover { color:var(--emas); }
        .badge { background:var(--emas); color:var(--gelap); border-radius:999px; padding:1px 9px; font-size:.8rem; font-weight:700; }
        .hero { background:linear-gradient(135deg,var(--merah),#5c1010); color:#fff; padding:70px 0; text-align:center; border-bottom:6px solid var(--emas); }
        .hero h1 { font-size:2.5rem; color:var(--emas); margin-bottom:10px; }
        .hero p { max-width:620px; margin:0 auto 24px; opacity:.95; }
        .btn { display:inline-block; background:var(--emas); color:var(--gelap); border:none; padding:10px 22px; border-radius:8px; font-weight:700; cursor:pointer; font-size:1rem; }
        .btn:hover { filter:brightness(.93); }
        .btn-red { background:var(--merah); color:#fff; }
        .btn-sm { padding:6px 14px; font-size:.9rem; }
        .btn-outline { background:transparent; border:2px solid var(--merah); color:var(--merah); }
        section { padding:40px 0; }
        h2.title { font-size:1.7rem; color:var(--merah); margin-bottom:20px; border-left:6px solid var(--emas); padding-left:12px; }
        .grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(240px,1fr)); gap:20px; }
        .card { background:#fff; border-radius:14px; padding:20px; box-shadow:0 2px 10px rgba(0,0,0,.08); display:flex; flex-direction:column; }
        .card .emoji { font-size:3rem; text-align:center; }
        .card h3 { margin:8px 0 4px; }
        .card .desc { font-size:.9rem; color:#6b5a50; flex:1; }
        .card .price { color:var(--merah); font-weight:700; margin:10px 0; }
        .tag { display:inline-block; font-size:.75rem; background:#f3e3b5; padding:2px 10px; border-radius:999px; }
        .filters { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:24px; }
        .filters a { padding:6px 16px; border:2px solid var(--merah); border-radius:999px; font-weight:600; }
        .filters a.active { background:var(--merah); color:#fff; }
        table { width:100%; border-collapse:collapse; background:#fff; border-radius:12px; overflow:hidden; }
        th, td { padding:12px 14px; text-align:left; border-bottom:1px solid #eee; }
        th { background:var(--merah); color:#fff; }
        input, textarea, select { width:100%; padding:10px; border:1px solid #cdbfae; border-radius:8px; font:inherit; margin-top:4px; }
        label { font-weight:600; display:block; margin-top:12px; }
        .alert { padding:12px 16px; border-radius:8px; margin:16px 0; }
        .alert-ok { background:#e1f5e1; border:1px solid #8fcf8f; }
        .alert-err { background:#fde2e2; border:1px solid #e39c9c; }
        .err-text { color:#b00020; font-size:.85rem; }
        .box { background:#fff; border-radius:14px; padding:24px; box-shadow:0 2px 10px rgba(0,0,0,.08); }
        .two-col { display:grid; grid-template-columns:1.4fr 1fr; gap:24px; }
        @media (max-width:760px){ .two-col{grid-template-columns:1fr;} .hero h1{font-size:1.9rem;} }
        .status { padding:3px 12px; border-radius:999px; font-size:.8rem; font-weight:700; }
        .st-baru { background:#ffe3b3; } .st-diproses { background:#cfe3ff; } .st-selesai { background:#cdeccd; }
        footer { background:var(--gelap); color:#d9c9b8; padding:28px 0; margin-top:40px; text-align:center; font-size:.9rem; }
        footer .srv { margin-top:8px; font-family:monospace; color:var(--emas); }
        .qty { width:70px; display:inline-block; }
        .inline { display:inline; }
    </style>
</head>
<body>
@php $cartCount = array_sum(session('cart', [])); @endphp
<nav>
    <div class="container">
        <a class="brand" href="{{ route('home') }}">🍛 RM Padang Minang Rasa</a>
        <div class="links">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('menu') }}">Menu</a>
            <a href="{{ route('cart.index') }}">Keranjang @if($cartCount)<span class="badge">{{ $cartCount }}</span>@endif</a>
            <a href="{{ route('admin.orders') }}">Admin</a>
        </div>
    </div>
</nav>

<main class="container">
    @if(session('success'))<div class="alert alert-ok">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-err">{{ session('error') }}</div>@endif
</main>

@yield('content')

<footer>
    <div class="container">
        <div>© {{ date('Y') }} RM Padang Minang Rasa — Tugas Besar Cloud Computing</div>
        <div class="srv">Dilayani oleh server: {{ gethostname() }}</div>
    </div>
</footer>
</body>
</html>
