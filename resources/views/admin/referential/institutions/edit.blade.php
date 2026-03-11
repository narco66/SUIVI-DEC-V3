@extends('layouts.app')

@section('content')
    @include('admin.referential._nav')
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h1 class="h5 mb-3">Modifier l'institution</h1>
            <form method="POST" action="{{ route('admin.institutions.update', $institution) }}">
                @csrf @method('PUT')
                @include('admin.referential.institutions.form')
            </form>
        </div>
    </div>
@endsection
