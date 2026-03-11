@extends('layouts.public')
@section('title', 'Processus de suivi | SUIVI-DEC')
@section('content')
    @include('public.pages.partials.page-header', [
        'title' => 'Processus de suivi des decisions',
        'subtitle' => 'Une chaine operationnelle standardisee pour transformer les decisions communautaires en resultats verifiables.',
    ])
    <section class="pb-5">
        <div class="container">
            <div class="row g-3">
                @foreach([
                    'Tenue de la session ou reunion de reference',
                    'Formalisation et enregistrement des decisions adoptees',
                    'Declinaison des decisions en plans, actions et activites',
                    'Affectation des responsabilites aux acteurs competents',
                    'Execution et mise a jour reguliere du suivi operationnel',
                    'Validation hierarchique des resultats et livrables',
                    'Consolidation des indicateurs et reporting strategique',
                ] as $index => $step)
                    <div class="col-md-6">
                        <div class="card feature-card h-100"><div class="card-body">
                            <div class="small text-secondary">Etape {{ $index + 1 }}</div>
                            <strong>{{ $step }}</strong>
                        </div></div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
