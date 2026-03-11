<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SUIVI-DEC - Plateforme institutionnelle de suivi des decisions communautaires de la CEEAC.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SUIVI-DEC | Commission de la CEEAC')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-ceeac.png') }}">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --ceeac-blue: #0b3a78;
            --ceeac-blue-deep: #082a57;
            --ceeac-gold: #c6a04d;
            --ceeac-slate: #4e5f78;
            --ceeac-bg: #f4f7fb;
        }
        body { background: linear-gradient(180deg, #f6f9ff 0%, var(--ceeac-bg) 42%, #ffffff 100%); color: #122033; }
        .navbar-public { background: rgba(11, 58, 120, 0.97); backdrop-filter: blur(6px); }
        .brand-mark { width: 50px; height: 50px; object-fit: contain; }
        .hero-panel {
            background: radial-gradient(circle at 20% 20%, rgba(198,160,77,.15), transparent 50%),
                        linear-gradient(150deg, var(--ceeac-blue-deep) 0%, var(--ceeac-blue) 62%, #0f4ea3 100%);
            border-radius: 1.2rem;
            color: #fff;
            box-shadow: 0 22px 48px rgba(9, 38, 81, .28);
        }
        .section-title { color: var(--ceeac-blue-deep); font-weight: 700; letter-spacing: .02em; }
        .kpi-card, .feature-card, .actor-card, .news-card, .resource-card { border: 0; border-radius: .9rem; box-shadow: 0 12px 30px rgba(28, 45, 78, .08); }
        .feature-icon { width: 3rem; height: 3rem; border-radius: .75rem; display: inline-flex; align-items: center; justify-content: center; background: rgba(11,58,120,.1); color: var(--ceeac-blue); font-size: 1.3rem; }
        .process-step { border-left: 4px solid rgba(11,58,120,.2); padding-left: 1rem; }
        .site-footer { background: #092b59; color: #dbe7ff; }
        .site-footer a { color: #fff; text-decoration: none; }
        .site-footer a:hover { text-decoration: underline; }
        .pill-tag { background: rgba(198,160,77,.2); color: #fff; border: 1px solid rgba(198,160,77,.4); }
    </style>
</head>
<body>
    @include('public.partials.navbar')
    <main class="pb-5">
        @yield('content')
    </main>
    @include('public.partials.footer')
    @stack('scripts')
</body>
</html>
