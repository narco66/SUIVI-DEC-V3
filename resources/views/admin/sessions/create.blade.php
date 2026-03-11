@extends('layouts.app')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h1 class="h5 mb-3">Creer une session</h1>
            <form method="POST" action="{{ route('admin.sessions.store') }}">
                @csrf
                @include('admin.sessions.partials.form', ['sessionModel' => null])
            </form>
        </div>
    </div>
@endsection
