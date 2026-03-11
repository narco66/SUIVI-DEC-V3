@extends('layouts.auth')
@section('title', 'Demande d\'accès')

@section('content')
<div class="sd-auth-card">
    <h1 class="sd-auth-title">Demande d'accès</h1>
    <p class="sd-auth-subtitle">Renseignez vos informations institutionnelles pour demander un accès.</p>

    @if($errors->any())
        <div class="alert alert-danger sd-alert mb-3">
            <i class="bi bi-exclamation-triangle-fill sd-alert-icon"></i>
            <div>{{ $errors->first() }}</div>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label"><i class="bi bi-person me-1 text-muted"></i>Nom complet</label>
            <input id="name" type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}" required autofocus placeholder="Prénom NOM">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label"><i class="bi bi-envelope me-1 text-muted"></i>Email institutionnel</label>
            <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" required placeholder="prenom.nom@ceeac.int">
        </div>
        <div class="mb-3">
            <label for="password" class="form-label"><i class="bi bi-lock me-1 text-muted"></i>Mot de passe</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   required placeholder="Minimum 10 caractères">
            <div class="form-text fs-11">Majuscules, minuscules, chiffres et symboles requis.</div>
        </div>
        <div class="mb-3">
            <label for="password_confirmation" class="form-label"><i class="bi bi-lock-fill me-1 text-muted"></i>Confirmer le mot de passe</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   class="form-control" required placeholder="••••••••••">
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="accept_terms" name="accept_terms" value="1" required>
            <label class="form-check-label" for="accept_terms" style="font-size:.8rem">
                J'accepte les règles de sécurité et de confidentialité de la plateforme SUIVI-DEC.
            </label>
        </div>
        <button class="btn btn-primary w-100 py-2" type="submit">
            <i class="bi bi-send me-2"></i>Soumettre la demande
        </button>
    </form>

    <div class="sd-auth-separator"></div>
    <p class="text-center mb-0" style="font-size:.78rem;color:#6c757d;">
        Déjà un compte ?
        <a href="{{ route('login') }}" style="color:var(--sd-primary);font-weight:600">Se connecter</a>
    </p>
</div>
@endsection
