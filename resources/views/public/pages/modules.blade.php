@extends('layouts.public')
@section('title', 'Modules | SUIVI-DEC')
@section('content')
    @include('public.pages.partials.page-header', [
        'title' => 'Modules fonctionnels',
        'subtitle' => 'SUIVI-DEC couvre le cycle institutionnel complet, de la decision jusqu\'au reporting et a l\'audit.',
    ])
    <section class="pb-5">
        <div class="container">
            <div class="table-responsive">
                <table class="table table-bordered bg-white shadow-sm">
                    <thead class="table-light">
                    <tr><th>Module</th><th>Finalite</th><th>Valeur institutionnelle</th></tr>
                    </thead>
                    <tbody>
                    <tr><td>Sessions et reunions</td><td>Structuration des instances et sessions</td><td>Cadre formel des decisions</td></tr>
                    <tr><td>Decisions</td><td>Registre des actes communautaires</td><td>Traçabilite normative</td></tr>
                    <tr><td>Planification</td><td>Declinaison en plans/actions/activites</td><td>Pilotage operationnel</td></tr>
                    <tr><td>Affectations</td><td>Attribution des responsabilites</td><td>Redevabilite des acteurs</td></tr>
                    <tr><td>Suivi operationnel</td><td>Avancement, risques, blocages</td><td>Gestion proactive</td></tr>
                    <tr><td>Validations</td><td>Circuit hierarchique</td><td>Conformite institutionnelle</td></tr>
                    <tr><td>Documents</td><td>Coffre documentaire securise</td><td>Justification et preuve</td></tr>
                    <tr><td>Notifications</td><td>Alertes et informations ciblees</td><td>Reactivite de gouvernance</td></tr>
                    <tr><td>Tableaux de bord</td><td>Visualisation KPI multi-niveaux</td><td>Aide a la decision</td></tr>
                    <tr><td>Rapports et audit</td><td>Exports et journal d'audit</td><td>Transparence et controle</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
