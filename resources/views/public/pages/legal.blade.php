@extends('layouts.public')
@section('title', 'Mentions legales | SUIVI-DEC')
@section('content')
    @include('public.pages.partials.page-header', [
        'title' => 'Mentions legales',
        'subtitle' => 'Informations legales relatives a l\'utilisation de la plateforme SUIVI-DEC.',
    ])
    <section class="pb-5">
        <div class="container">
            <div class="card feature-card">
                <div class="card-body">
                    <h6>Editeur</h6>
                    <p>Commission de la CEEAC - Secretariat executif, Libreville, Gabon.</p>
                    <h6>Objet du service</h6>
                    <p>SUIVI-DEC est un service institutionnel dedie au suivi des decisions communautaires et a la coordination de leur mise en oeuvre.</p>
                    <h6>Propriete intellectuelle</h6>
                    <p>Les contenus, marques, logos et elements graphiques relevent de la Commission de la CEEAC ou de leurs titulaires respectifs. Toute reproduction non autorisee est interdite.</p>
                    <h6>Responsabilite</h6>
                    <p>La Commission s'efforce d'assurer l'exactitude des informations diffusees. L'utilisateur demeure responsable de l'usage fait des informations accessibles dans le cadre de ses habilitations.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
