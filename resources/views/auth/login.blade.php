@extends('layouts.auth')
@section('title', 'Connexion')

@section('content')
<div class="sd-auth-card">
    <h1 class="sd-auth-title">Connexion</h1>
    <p class="sd-auth-subtitle">Accès réservé aux agents institutionnels autorisés.</p>

    @if($errors->any())
        <div class="alert alert-danger sd-alert mb-3">
            <i class="bi bi-exclamation-triangle-fill sd-alert-icon"></i>
            <div>{{ $errors->first() }}</div>
        </div>
    @endif

    @if(session('status'))
        <div class="alert alert-success sd-alert mb-3">
            <i class="bi bi-check-circle-fill sd-alert-icon"></i>
            <div>{{ session('status') }}</div>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">
                <i class="bi bi-envelope me-1 text-muted"></i>Adresse email institutionnelle
            </label>
            <input id="email" type="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" required autofocus
                   placeholder="prenom.nom@ceeac.int">
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">
                <i class="bi bi-lock me-1 text-muted"></i>Mot de passe
            </label>
            <div class="input-group">
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       required placeholder="••••••••••">
                <button type="button" class="btn btn-outline-secondary"
                        onclick="const p=document.getElementById('password'); p.type=p.type==='password'?'text':'password'; this.querySelector('i').className='bi bi-eye'+(p.type==='text'?'-slash':'')"
                        tabindex="-1" title="Afficher / masquer">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember" style="font-size:.8rem">
                    Se souvenir de moi
                </label>
            </div>
            <a href="{{ route('password.request') }}" style="font-size:.8rem; color:var(--sd-primary)">
                Mot de passe oublié ?
            </a>
        </div>

        <button class="btn btn-primary w-100 py-2" type="submit">
            <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
        </button>
    </form>

    <div class="sd-auth-separator"></div>

    <p class="text-center mb-0" style="font-size:.78rem; color:#6c757d;">
        Pas encore de compte ?
        <a href="{{ route('register') }}" style="color:var(--sd-primary); font-weight:600">Demander un accès</a>
    </p>
</div>
@endsection
