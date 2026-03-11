@extends('layouts.app')
@section('content')
    <h1 class="h4 mb-3">Nouveau parametre</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.settings.store') }}">
                @csrf
                @include('admin.settings.partials.form')
                <button class="btn btn-primary" type="submit">Enregistrer</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.settings.index') }}">Annuler</a>
            </form>
        </div>
    </div>
@endsection
