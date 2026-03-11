@extends('layouts.app')
@section('content')
    <h1 class="h4 mb-3">Modifier un document</h1>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.documents.update', $document) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.documents.partials.form')
                <div class="mt-3">
                    <button class="btn btn-primary" type="submit">Mettre a jour</button>
                    <a class="btn btn-outline-secondary" href="{{ route('admin.documents.index') }}">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection
