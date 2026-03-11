@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h5 mb-3">Creer un utilisateur</h1>
                    <form method="POST" action="{{ route('admin.users.store') }}">
                        @csrf
                        @include('admin.users.partials.form', ['user' => null])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
