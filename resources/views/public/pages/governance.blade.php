@extends('layouts.public')
@section('title', 'Gouvernance et acteurs | SUIVI-DEC')
@section('content')
    @include('public.pages.partials.page-header', [
        'title' => 'Gouvernance et acteurs',
        'subtitle' => 'La gouvernance de SUIVI-DEC repose sur une repartition claire des responsabilites et des niveaux de validation.',
    ])
    <section class="pb-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <h5>Instances de pilotage</h5>
                    <ul>
                        <li>Presidence de la Commission : orientation strategique et arbitrage.</li>
                        <li>Vice-presidence : coordination des dispositifs transversaux.</li>
                        <li>Commissaires : supervision sectorielle des engagements.</li>
                        <li>Secretaire General : coherence administrative et suivi institutionnel.</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <h5>Acteurs d'execution</h5>
                    <ul>
                        <li>Directions techniques : execution metier des actions.</li>
                        <li>Directions d'appui et de soutien : appui administratif et logistique.</li>
                        <li>Etats membres : contribution aux engagements communautaires.</li>
                        <li>Administrateurs systeme : securite, disponibilite et support applicatif.</li>
                    </ul>
                </div>
            </div>
            <div class="alert alert-primary mt-3 mb-0">
                La plateforme applique un principe de responsabilite explicite: toute action, validation et extraction est traçable et rattachee a un acteur habilite.
            </div>
        </div>
    </section>
@endsection
