@extends('layouts.public')
@section('title', 'Objectifs | SUIVI-DEC')
@section('content')
    @include('public.pages.partials.page-header', [
        'title' => 'Objectifs de la plateforme',
        'subtitle' => 'Structurer le cycle complet de suivi des decisions communautaires et renforcer le pilotage strategique de la CEEAC.',
    ])
    <section class="pb-5">
        <div class="container">
            <div class="row g-3">
                @foreach([
                    ['Centraliser les informations', 'Disposer d\'un registre unique des decisions, plans, activites et preuves.'],
                    ['Mesurer l\'execution', 'Suivre l\'avancement reel, identifier retards, risques et blocages.'],
                    ['Renforcer la responsabilite', 'Assigner clairement les roles et les obligations de resultat.'],
                    ['Fiabiliser la validation', 'Appliquer un circuit hierarchique de validation institutionnelle.'],
                    ['Faciliter la coordination regionale', 'Partager une vision commune entre instances, directions et Etats membres.'],
                    ['Ameliorer la prise de decision', 'Fournir des dashboards et reportings exploitables pour arbitrage.'],
                ] as $goal)
                    <div class="col-md-6">
                        <div class="card feature-card h-100"><div class="card-body">
                            <h6>{{ $goal[0] }}</h6>
                            <p class="small text-secondary mb-0">{{ $goal[1] }}</p>
                        </div></div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
