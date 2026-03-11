@extends('layouts.app')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h1 class="h5 mb-3">Modifier l'affectation</h1>
            <form method="POST" action="{{ route('admin.assignments.update', $assignment) }}">
                @csrf
                @method('PUT')
                @include('admin.assignments.partials.form', ['assignment' => $assignment])
            </form>
        </div>
    </div>
@endsection
