@extends('layouts.public')

@section('title', 'SUIVI-DEC | Plateforme institutionnelle CEEAC')

@section('content')
    <section class="pt-5 pb-4">
        <div class="container">
            <div class="hero-panel p-4 p-lg-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <span class="badge pill-tag mb-3">Plateforme institutionnelle securisee</span>
                        <h1 class="display-6 fw-bold mb-3">SUIVI-DEC : suivi strategique de la mise en oeuvre des decisions communautaires</h1>
                        <p class="lead mb-4">La Commission de la CEEAC dispose d'un dispositif numerique unifie pour piloter l'execution des engagements, renforcer la redevabilite des acteurs et fiabiliser le reporting regional.</p>
                        <div class="d-flex flex-wrap gap-2">
                            @auth
                                <a href="{{ route('dashboard') }}" class="btn btn-warning btn-lg">Acces plateforme</a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-warning btn-lg">Se connecter</a>
                            @endauth
                            <a href="{{ route('public.about') }}" class="btn btn-outline-light btn-lg">Decouvrir SUIVI-DEC</a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="bg-white text-dark rounded-4 p-4 shadow-lg">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img src="{{ asset('images/logo-ceeac.png') }}" alt="Logo CEEAC" class="brand-mark" onerror="this.style.display='none'; this.nextElementSibling.classList.remove('d-none');">
                                <span class="d-none badge bg-primary">CEEAC</span>
                                <div>
                                    <strong class="d-block">Commission de la CEEAC</strong>
                                    <small class="text-secondary">Coordination regionale et suivi des engagements</small>
                                </div>
                            </div>
                            <ul class="list-unstyled mb-0 small">
                                <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Traçabilite de bout en bout des decisions</li>
                                <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Validation hierarchique multi-niveaux</li>
                                <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Tableaux de bord executifs et operationnels</li>
                                <li><i class="bi bi-check2-circle text-success me-2"></i>Rapports institutionnels auditables</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="why" class="py-5">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-5">
                    <h2 class="section-title mb-3">Pourquoi SUIVI-DEC ?</h2>
                    <p>Les decisions communautaires exigent un mecanisme robuste de pilotage, de suivi et d'evaluation. SUIVI-DEC repond a ce besoin en centralisant les informations de reference, les plans d'action, les affectations, les validations et les preuves documentaires.</p>
                    <p class="mb-0">La plateforme securise les responsabilites, facilite la coordination inter-directions et fournit aux instances de gouvernance une visibilite objective sur l'etat d'execution des engagements regionaux.</p>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-md-6"><div class="card feature-card h-100"><div class="card-body"><h6 class="mb-2">Centralisation institutionnelle</h6><p class="small mb-0">Registre unique des decisions, actions, activites et livrables.</p></div></div></div>
                        <div class="col-md-6"><div class="card feature-card h-100"><div class="card-body"><h6 class="mb-2">Responsabilisation des acteurs</h6><p class="small mb-0">Affectations nominatives, echeances, validations et historique des actions.</p></div></div></div>
                        <div class="col-md-6"><div class="card feature-card h-100"><div class="card-body"><h6 class="mb-2">Pilotage par la preuve</h6><p class="small mb-0">Suivi operationnel, documents justificatifs et audit trail natif.</p></div></div></div>
                        <div class="col-md-6"><div class="card feature-card h-100"><div class="card-body"><h6 class="mb-2">Alerte et performance</h6><p class="small mb-0">Notifications, indicateurs et reporting pour arbitrage strategique.</p></div></div></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="py-5 bg-white">
        <div class="container">
            <h2 class="section-title mb-4">Fonctionnalites cles</h2>
            <div class="row g-3">
                @foreach([
                    ['bi-calendar-event', 'Sessions et reunions', 'Cadre formel des instances et ordres du jour.'],
                    ['bi-journal-check', 'Decisions', 'Enregistrement structure des actes et decisions communautaires.'],
                    ['bi-diagram-3', 'Planification', 'Declinaison en axes, actions, activites, jalons et livrables.'],
                    ['bi-activity', 'Suivi operationnel', 'Saisie d\'avancement, risques, blocages et actions correctives.'],
                    ['bi-shield-check', 'Validation hierarchique', 'Circuit de validation par niveau d\'autorite.'],
                    ['bi-folder2-open', 'Gestion documentaire', 'Archivage des preuves, references et documents officiels.'],
                    ['bi-bell', 'Notifications et alertes', 'Diffusion ciblee des evenements critiques et validations.'],
                    ['bi-speedometer2', 'Tableaux de bord', 'Visualisation executive et operationnelle des KPI.'],
                    ['bi-file-earmark-bar-graph', 'Rapports analytiques', 'Exports institutionnels Excel/PDF audites.'],
                    ['bi-search', 'Audit et traçabilite', 'Historique complet des operations et des acces.'],
                ] as $item)
                    <div class="col-md-6 col-xl-4">
                        <div class="card feature-card h-100">
                            <div class="card-body">
                                <div class="feature-icon mb-3"><i class="bi {{ $item[0] }}"></i></div>
                                <h6>{{ $item[1] }}</h6>
                                <p class="small text-secondary mb-0">{{ $item[2] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="actors" class="py-5">
        <div class="container">
            <h2 class="section-title mb-4">Acteurs concernes</h2>
            <div class="row g-3">
                @foreach([
                    'Presidence de la Commission',
                    'Vice-presidence',
                    'Commissaires',
                    'Secretaire General',
                    'Directions techniques',
                    'Directions d\'appui et de soutien',
                    'Etats membres',
                    'Administrateurs systeme',
                ] as $actor)
                    <div class="col-md-6 col-lg-3">
                        <div class="card actor-card h-100"><div class="card-body"><i class="bi bi-people-fill text-primary me-2"></i>{{ $actor }}</div></div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="process" class="py-5 bg-white">
        <div class="container">
            <h2 class="section-title mb-4">Processus simplifie</h2>
            <div class="row g-3">
                @foreach([
                    'Tenue de la session / reunion',
                    'Enregistrement des decisions',
                    'Declinaison en actions / activites',
                    'Affectation des responsabilites',
                    'Mise a jour de l\'execution',
                    'Validation hierarchique',
                    'Rapports strategiques',
                ] as $index => $step)
                    <div class="col-md-6 col-lg-4">
                        <div class="process-step">
                            <div class="small text-secondary">Etape {{ $index + 1 }}</div>
                            <strong>{{ $step }}</strong>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="indicators" class="py-5">
        <div class="container">
            <h2 class="section-title mb-4">Indicateurs de pilotage</h2>
            <div class="row g-3">
                <div class="col-md-4"><div class="card kpi-card"><div class="card-body"><div class="small text-secondary">Decisions suivies</div><div class="display-6">{{ number_format($metrics['decisions']) }}</div></div></div></div>
                <div class="col-md-4"><div class="card kpi-card"><div class="card-body"><div class="small text-secondary">Taux moyen d'execution</div><div class="display-6">{{ $metrics['execution_rate'] }}%</div></div></div></div>
                <div class="col-md-4"><div class="card kpi-card"><div class="card-body"><div class="small text-secondary">Validations en attente</div><div class="display-6">{{ $metrics['pending_validations'] }}</div></div></div></div>
                <div class="col-md-4"><div class="card kpi-card"><div class="card-body"><div class="small text-secondary">Activites en retard</div><div class="display-6">{{ $metrics['late_activities'] }}</div></div></div></div>
                <div class="col-md-4"><div class="card kpi-card"><div class="card-body"><div class="small text-secondary">Documents justificatifs</div><div class="display-6">{{ number_format($metrics['documents']) }}</div></div></div></div>
                <div class="col-md-4"><div class="card kpi-card"><div class="card-body"><div class="small text-secondary">Rapports generes</div><div class="display-6">{{ $metrics['reports'] }}</div></div></div></div>
            </div>
        </div>
    </section>

    <section id="news" class="py-5 bg-white">
        <div class="container">
            <h2 class="section-title mb-4">Actualites et annonces</h2>
            <div class="row g-3">
                @foreach($news as $item)
                    <div class="col-lg-4">
                        <div class="card news-card h-100">
                            <div class="card-body">
                                <div class="small text-secondary mb-1">{{ $item['date'] }}</div>
                                <h6>{{ $item['title'] }}</h6>
                                <p class="small text-secondary mb-0">{{ $item['excerpt'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="resources" class="py-5">
        <div class="container">
            <h2 class="section-title mb-4">Ressources utiles</h2>
            <div class="row g-3">
                @foreach([
                    ['A propos de SUIVI-DEC', route('public.about')],
                    ['Objectifs de la plateforme', route('public.objectives')],
                    ['Modules fonctionnels', route('public.modules')],
                    ['Processus de suivi', route('public.process')],
                    ['Gouvernance et acteurs', route('public.governance')],
                    ['Securite et confidentialite', route('public.security')],
                    ['Centre d\'aide / FAQ', route('public.help')],
                    ['Contact', route('public.contact')],
                    ['Mentions legales', route('public.legal')],
                    ['Politique de confidentialite', route('public.privacy')],
                ] as $resource)
                    <div class="col-md-6 col-lg-4">
                        <a href="{{ $resource[1] }}" class="card resource-card h-100 text-decoration-none text-dark">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <span>{{ $resource[0] }}</span>
                                <i class="bi bi-arrow-right-circle text-primary"></i>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
