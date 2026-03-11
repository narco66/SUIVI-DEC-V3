@extends('layouts.auth')

@section('title', 'Renouvellement du mot de passe')

@section('content')
<div class="sd-auth-card">
    <div class="mb-3 text-center">
        <span class="badge bg-warning text-dark fw-600 px-3 py-2">
            <i class="bi bi-shield-exclamation me-1"></i>Renouvellement obligatoire
        </span>
    </div>
    <h1 class="sd-auth-title">Nouveau mot de passe</h1>
    <p class="sd-auth-subtitle">Votre mot de passe a expiré conformément à la politique de sécurité institutionnelle (90 jours).</p>

    @if($errors->any())
        <div class="alert alert-danger sd-alert mb-3">
            <i class="bi bi-exclamation-triangle-fill sd-alert-icon"></i>
            <div>{{ $errors->first() }}</div>
        </div>
    @endif

    <form method="POST" action="{{ route('password.expired.update') }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label for="current_password" class="form-label"><i class="bi bi-lock me-1 text-muted"></i>Mot de passe actuel</label>
            <input id="current_password" type="password" name="current_password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label"><i class="bi bi-lock-fill me-1 text-muted"></i>Nouveau mot de passe</label>
            <input id="password" type="password" name="password" class="form-control" required placeholder="Minimum 10 caractères">
            <div class="form-text fs-11">Majuscules, minuscules, chiffres et symboles requis.</div>
        </div>
        <div class="mb-3">
            <label for="password_confirmation" class="form-label"><i class="bi bi-check-circle me-1 text-muted"></i>Confirmation</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2">
            <i class="bi bi-shield-check me-2"></i>Mettre à jour
        </button>
    </form>
</div>
@endsection
