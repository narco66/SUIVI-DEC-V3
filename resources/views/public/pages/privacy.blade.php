@extends('layouts.public')
@section('title', 'Politique de confidentialite | SUIVI-DEC')
@section('content')
    @include('public.pages.partials.page-header', [
        'title' => 'Politique de confidentialite',
        'subtitle' => 'Principes de traitement et de protection des donnees sur la plateforme SUIVI-DEC.',
    ])
    <section class="pb-5">
        <div class="container">
            <div class="row g-3">
                <div class="col-lg-6">
                    <div class="card feature-card h-100"><div class="card-body">
                        <h6>Donnees traitees</h6>
                        <p class="small mb-0">Informations d'identification professionnelle, donnees de suivi operationnel, metadata techniques de traçabilite et journaux d'audit.</p>
                    </div></div>
                </div>
                <div class="col-lg-6">
                    <div class="card feature-card h-100"><div class="card-body">
                        <h6>Finalites</h6>
                        <p class="small mb-0">Gouvernance institutionnelle, pilotage de l'execution des decisions, controle interne, production de reporting et securite des operations.</p>
                    </div></div>
                </div>
                <div class="col-lg-6">
                    <div class="card feature-card h-100"><div class="card-body">
                        <h6>Confidentialite</h6>
                        <p class="small mb-0">Acces base sur les roles, segmentation des permissions, journalisation systematique des actions et limitation de diffusion des informations sensibles.</p>
                    </div></div>
                </div>
                <div class="col-lg-6">
                    <div class="card feature-card h-100"><div class="card-body">
                        <h6>Droits et gouvernance</h6>
                        <p class="small mb-0">Toute demande institutionnelle relative aux donnees doit etre adressee au point focal SUIVI-DEC via les canaux officiels de la Commission.</p>
                    </div></div>
                </div>
            </div>
        </div>
    </section>
@endsection
