@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h5 mb-3">Verification de l'adresse email</h1>
                    <p class="text-secondary">
                        Merci de verifier votre adresse email avant d'acceder au dashboard.
                    </p>
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="btn btn-primary">Renvoyer le lien de verification</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
