<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Connexion') — SUIVI-DEC</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background: linear-gradient(135deg, #0f2240 0%, #1B3A6B 60%, #2a4f8f 100%); min-height:100vh;">

<div class="sd-auth-wrap">
    <div class="sd-auth-panel">

        {{-- Logo --}}
        <div class="sd-auth-logo">
            <div class="logo-ring">SD</div>
            <div class="logo-name">SUIVI-DEC</div>
            <div class="logo-org">Communauté Économique des États de l'Afrique Centrale</div>
        </div>

        @yield('content')

        {{-- Footer --}}
        <p class="text-center mt-4" style="font-size:.68rem; color:rgba(255,255,255,.35);">
            &copy; {{ date('Y') }} Commission de la CEEAC — Plateforme institutionnelle à diffusion restreinte
        </p>

    </div>
</div>

@stack('scripts')
</body>
</html>
