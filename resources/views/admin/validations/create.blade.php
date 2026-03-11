@extends('layouts.app')
@section('content')
    <h1 class="h4 mb-3">Nouvelle demande de validation</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.validations.store') }}">
                @csrf
                @include('admin.validations.partials.form')
                <div class="mt-3">
                    <button class="btn btn-primary" type="submit">Enregistrer</button>
                    <a class="btn btn-outline-secondary" href="{{ route('admin.validations.index') }}">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection
