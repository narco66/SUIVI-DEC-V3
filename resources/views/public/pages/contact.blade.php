@extends('layouts.public')
@section('title', 'Contact | SUIVI-DEC')
@section('content')
    @include('public.pages.partials.page-header', [
        'title' => 'Contact',
        'subtitle' => 'Pour toute demande institutionnelle relative a SUIVI-DEC, utilisez les canaux ci-dessous.',
    ])
    <section class="pb-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card feature-card h-100"><div class="card-body">
                        <h6>Point focal plateforme</h6>
                        <p class="mb-1"><i class="bi bi-envelope me-2 text-primary"></i>suivi-dec@ceeac.int</p>
                        <p class="mb-1"><i class="bi bi-telephone me-2 text-primary"></i>+241 11 44 55 66</p>
                        <p class="mb-0"><i class="bi bi-geo-alt me-2 text-primary"></i>Commission de la CEEAC, Libreville, Gabon</p>
                    </div></div>
                </div>
                <div class="col-lg-6">
                    <div class="card feature-card h-100"><div class="card-body">
                        <h6>Support fonctionnel</h6>
                        <p class="small text-secondary mb-2">Pour les demandes relatives aux modules metier (decisions, planification, validations, reporting).</p>
                        <ul class="small mb-0">
                            <li>Objet: [SUIVI-DEC][FONCTIONNEL] Votre sujet</li>
                            <li>Delai cible de reponse: 48h ouvrables</li>
                            <li>Escalade: Secretariat General / direction de tutelle</li>
                        </ul>
                    </div></div>
                </div>
            </div>
        </div>
    </section>
@endsection
