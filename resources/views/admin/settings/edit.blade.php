@extends('layouts.app')
@section('content')
    <h1 class="h4 mb-3">Modifier un parametre</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.settings.update', $setting) }}">
                @csrf
                @method('PUT')
                @include('admin.settings.partials.form')
                <button class="btn btn-primary" type="submit">Mettre a jour</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.settings.index') }}">Annuler</a>
            </form>
        </div>
    </div>
@endsection
