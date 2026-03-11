@extends('layouts.public')
@section('title', 'Centre d\'aide | SUIVI-DEC')
@section('content')
    @include('public.pages.partials.page-header', [
        'title' => 'Centre d\'aide / FAQ',
        'subtitle' => 'Ressources de support pour une prise en main rapide de la plateforme.',
    ])
    <section class="pb-5">
        <div class="container">
            <div class="accordion" id="faq">
                @foreach([
                    ['Comment acceder a la plateforme ?', 'L\'acces s\'effectue via le bouton "Se connecter". Les droits sont attribues selon votre role institutionnel.'],
                    ['Qui peut valider une decision ?', 'Les validations suivent un workflow hierarchique defini par la gouvernance: commissaires, presidence et profils habilites.'],
                    ['Comment ajouter un document justificatif ?', 'Dans le module Documents, creez une entree reliee a la decision ou au suivi operationnel puis televersez le fichier.'],
                    ['Comment suivre les activites en retard ?', 'Le dashboard operationnel et le module de suivi mettent en evidence les statuts critiques et les echeances depassees.'],
                    ['Les exports sont-ils tracés ?', 'Oui. Les exports de reporting et d\'audit sont journalises automatiquement dans le systeme de traçabilite.'],
                ] as $index => $item)
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq-heading-{{ $index }}">
                            <button class="accordion-button {{ $index ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq-body-{{ $index }}">
                                {{ $item[0] }}
                            </button>
                        </h2>
                        <div id="faq-body-{{ $index }}" class="accordion-collapse collapse {{ $index ? '' : 'show' }}" data-bs-parent="#faq">
                            <div class="accordion-body">{{ $item[1] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
