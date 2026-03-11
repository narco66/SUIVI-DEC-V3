@extends('layouts.public')
@section('title', 'Securite et confidentialite | SUIVI-DEC')
@section('content')
    @include('public.pages.partials.page-header', [
        'title' => 'Securite et confidentialite',
        'subtitle' => 'SUIVI-DEC integre des mecanismes de securite conformes aux exigences institutionnelles de gouvernance publique.',
    ])
    <section class="pb-5">
        <div class="container">
            <div class="row g-3">
                @foreach([
                    ['Controle d\'acces', 'Authentification, verification email, roles et permissions granulaire par profil.'],
                    ['Protection applicative', 'Validation stricte des entrees, politiques de securite et middleware de protection.'],
                    ['Traçabilite', 'Audit trail natif sur les operations critiques, validations et exports.'],
                    ['Protection documentaire', 'Stockage prive des documents avec restrictions de consultation et telechargement.'],
                    ['Confidentialite', 'Parametres sensibles chiffrables et gestion des droits par niveau institutionnel.'],
                    ['Resilience', 'Architecture Laravel, queues, logs et procedures d\'exploitation pour la continuite de service.'],
                ] as $item)
                    <div class="col-md-6">
                        <div class="card feature-card h-100"><div class="card-body">
                            <h6>{{ $item[0] }}</h6>
                            <p class="small text-secondary mb-0">{{ $item[1] }}</p>
                        </div></div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
