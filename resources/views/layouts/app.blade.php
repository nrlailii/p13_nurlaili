<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('app.name', 'Toko Online') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; margin: 0; padding: 0; background: #f7f7f7; color: #111; }
        .local-flag { position: fixed; right: 12px; top: 12px; background: #ffedd5; color: #7c2d12; padding: 6px 10px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,.06); font-weight:600; z-index:9999; }
        .local-variant body, .local-variant { }
        .local-variant .card { border-color: #fcd34d; }
        .local-variant .btn-primary { background: #b45309; }
        .local-variant a { color: #b45309; }
        .container { max-width: 1100px; margin: 0 auto; padding: 24px; }
        .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 4px 18px rgba(15,23,42,.06); padding: 24px; }
        .grid { display: grid; gap: 18px; }
        .grid-3 { grid-template-columns: repeat(auto-fit,minmax(250px,1fr)); }
        .btn { display: inline-flex; align-items: center; justify-content: center; padding: 0.75rem 1rem; border-radius: 10px; text-decoration: none; border: none; cursor: pointer; }
        .btn-primary { background: #1d4ed8; color: white; }
        .btn-secondary { background: #e5e7eb; color: #111827; }
        .badge { display: inline-block; padding: .25rem .6rem; border-radius: 9999px; background: #dbeafe; color: #1e40af; font-size: .8rem; }
        .label { display: block; margin-bottom: .5rem; font-weight: 600; }
        .input, .select, .textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: .75rem; padding: .8rem; font-size: .95rem; }
        .footer { margin-top: 40px; text-align: center; color: #6b7280; font-size: .9rem; }
        a { color: #1d4ed8; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 10px; border-bottom: 1px solid #e5e7eb; text-align: left; }
        th { background: #f3f4f6; font-weight: 600; }
        .alert { padding: 14px 16px; border-radius: 12px; background: #d1fae5; color: #065f46; margin-bottom: 24px; }
    </style>
</head>
    @php
        $isLocal8083 = request()->getPort() == 8083 || str_contains(request()->getHttpHost(), '8083');
    @endphp

    <body class="{{ $isLocal8083 ? 'local-variant' : '' }}">
    <div class="container">
            @if($isLocal8083)
                <div class="local-flag">LOCAL: localhost:8083</div>
            @endif
        <header class="card" style="margin-bottom: 24px;">
            <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap: 12px;">
                <div>
                    <h1 style="margin:0; font-size:1.75rem;">{{ config('app.name', 'Toko Online') }}</h1>
                    <p style="margin: .5rem 0 0; color:#6b7280;">mini sistem toko online dengan kategori, produk, dan tag.</p>
                </div>
                <nav style="display:flex; gap:12px; flex-wrap:wrap;">
                    <a class="btn btn-secondary" href="{{ route('products.index') }}">Beranda</a>
                    <a class="btn btn-secondary" href="{{ route('admin.products.index') }}">Admin Produk</a>
                    <a class="btn btn-secondary" href="{{ route('admin.orders.index') }}">Admin Orders</a>
                </nav>
            </div>
        </header>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @yield('content')

        <footer class="footer">Dibangun sebagai tugas toko online Laravel – migration, Eloquent, relationship.</footer>
    </div>
</body>
</html>
