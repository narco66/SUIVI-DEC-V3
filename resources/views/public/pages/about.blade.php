@extends('layouts.public')
@section('title', 'A propos | SUIVI-DEC')
@section('content')
    @include('public.pages.partials.page-header', [
        'title' => 'A propos de SUIVI-DEC',
        'subtitle' => 'SUIVI-DEC est la plateforme institutionnelle de reference pour le suivi de la mise en oeuvre des decisions communautaires de la CEEAC.',
    ])
    <section class="pb-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-7">
                    <p>SUIVI-DEC reunit, dans un environnement securise unique, les informations strategiques issues des sessions, reunions, actes et decisions communautaires. La plateforme apporte un cadre normalise pour transformer les engagements politiques en actions mesurables.</p>
                    <p>Elle soutient la gouvernance de la Commission par un pilotage base sur les preuves, une redevabilite des acteurs et une capacite de reporting consolidee vers les instances de decision.</p>
                </div>
                <div class="col-lg-5">
                    <div class="card feature-card"><div class="card-body">
                        <h6>Principes directeurs</h6>
                        <ul class="small mb-0">
                            <li>Rigueur institutionnelle</li>
                            <li>Traçabilite complete des operations</li>
                            <li>Transparence dans la chaine de responsabilite</li>
                            <li>Performance et redevabilite regionales</li>
                        </ul>
                    </div></div>
                </div>
            </div>
        </div>
    </section>
@endsection
