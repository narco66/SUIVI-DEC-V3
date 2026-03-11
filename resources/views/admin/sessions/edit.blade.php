@extends('layouts.app')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h1 class="h5 mb-3">Modifier la session</h1>
            <form method="POST" action="{{ route('admin.sessions.update', $session) }}">
                @csrf
                @method('PUT')
                @include('admin.sessions.partials.form', ['sessionModel' => $session])
            </form>
        </div>
    </div>
@endsection
