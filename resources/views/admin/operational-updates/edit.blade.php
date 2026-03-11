@extends('layouts.app')
@section('content')
    <h1 class="h4 mb-3">Modifier un suivi operationnel</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.operational-updates.update', $operationalUpdate) }}">
                @csrf
                @method('PUT')
                @include('admin.operational-updates.partials.form')
                <div class="mt-3">
                    <button class="btn btn-primary" type="submit">Mettre a jour</button>
                    <a class="btn btn-outline-secondary" href="{{ route('admin.operational-updates.index') }}">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection
