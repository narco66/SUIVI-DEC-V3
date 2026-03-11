@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-lg-5">
                    <p class="text-uppercase text-secondary small mb-2">Commission de la CEEAC</p>
                    <h1 class="display-6 mb-3">SUIVI-DEC v3 - Plateforme institutionnelle securisee</h1>
                    <p class="text-secondary mb-4">
                        Suivi centralise de la mise en oeuvre des decisions communautaires:
                        planification, execution, validation, reporting et audit.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-primary">Acceder au dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary">Se connecter</a>
                            <a href="{{ route('register') }}" class="btn btn-outline-primary">Creer un compte</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
