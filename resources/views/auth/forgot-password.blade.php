@extends('layouts.auth')
@section('title', 'Réinitialisation du mot de passe')

@section('content')
<div class="sd-auth-card">
    <h1 class="sd-auth-title"><i class="bi bi-key me-2"></i>Réinitialisation</h1>
    <p class="sd-auth-subtitle">Un lien de réinitialisation sera envoyé à votre adresse institutionnelle.</p>

    @if(session('status'))
        <div class="alert alert-success sd-alert mb-3">
            <i class="bi bi-check-circle-fill sd-alert-icon"></i>
            <div>{{ session('status') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger sd-alert mb-3">
            <i class="bi bi-exclamation-triangle-fill sd-alert-icon"></i>
            <div>{{ $errors->first() }}</div>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label"><i class="bi bi-envelope me-1 text-muted"></i>Email institutionnel</label>
            <input id="email" type="email" name="email" class="form-control"
                   value="{{ old('email') }}" required autofocus placeholder="prenom.nom@ceeac.int">
        </div>
        <button class="btn btn-primary w-100 py-2" type="submit">
            <i class="bi bi-send me-2"></i>Envoyer le lien
        </button>
    </form>

    <div class="sd-auth-separator"></div>
    <p class="text-center mb-0" style="font-size:.78rem;color:#6c757d;">
        <a href="{{ route('login') }}" style="color:var(--sd-primary);font-weight:600">
            <i class="bi bi-arrow-left me-1"></i>Retour à la connexion
        </a>
    </p>
</div>
@endsection
