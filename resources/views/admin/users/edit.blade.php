@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h5 mb-3">Modifier l'utilisateur</h1>
                    <form method="POST" action="{{ route('admin.users.update', $user) }}">
                        @csrf
                        @method('PUT')
                        @include('admin.users.partials.form', ['user' => $user])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
