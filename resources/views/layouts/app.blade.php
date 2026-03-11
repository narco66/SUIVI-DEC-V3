<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SUIVI-DEC') — CEEAC</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>

{{-- ── Overlay mobile ──────────────────────────────────────── --}}
<div class="sd-overlay" id="sdOverlay"></div>

{{-- ════════════════════════════════════════════════════════
     SIDEBAR
     ════════════════════════════════════════════════════════ --}}
<aside id="sd-sidebar">

    {{-- Brand --}}
    <a href="{{ route('dashboard') }}" class="sd-brand" style="text-decoration:none">
        <div class="sd-brand-logo">SD</div>
        <div class="sd-brand-text">
            <div class="sd-brand-name">SUIVI-DEC</div>
            <div class="sd-brand-org">CEEAC / ECCAS</div>
        </div>
    </a>

    {{-- Navigation --}}
    <nav class="sd-nav" id="sdNav">

        {{-- Accueil --}}
        <a href="{{ route('dashboard') }}"
           class="sd-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 sd-nav-icon"></i>
            <span>Tableau de bord</span>
        </a>

        {{-- Référentiel --}}
        @can('reference.manage')
        <div class="sd-nav-label">Référentiel</div>
        <button class="sd-nav-item" data-bs-toggle="collapse" data-bs-target="#navRef" aria-expanded="{{ request()->routeIs('admin.countries.*','admin.institutions.*','admin.departments.*','admin.directions.*','admin.organs.*') ? 'true' : 'false' }}">
            <i class="bi bi-building sd-nav-icon"></i>
            <span>Référentiel</span>
            <i class="bi bi-chevron-right sd-nav-arrow"></i>
        </button>
        <div class="collapse sd-submenu {{ request()->routeIs('admin.countries.*','admin.institutions.*','admin.departments.*','admin.directions.*','admin.organs.*') ? 'show' : '' }}" id="navRef">
            <a href="{{ route('admin.countries.index') }}"    class="sd-nav-item {{ request()->routeIs('admin.countries.*') ? 'active' : '' }}"><i class="bi bi-flag sd-nav-icon"></i><span>États membres</span></a>
            <a href="{{ route('admin.institutions.index') }}" class="sd-nav-item {{ request()->routeIs('admin.institutions.*') ? 'active' : '' }}"><i class="bi bi-bank sd-nav-icon"></i><span>Institutions</span></a>
            <a href="{{ route('admin.departments.index') }}"  class="sd-nav-item {{ request()->routeIs('admin.departments.*') ? 'active' : '' }}"><i class="bi bi-diagram-3 sd-nav-icon"></i><span>Départements</span></a>
            <a href="{{ route('admin.directions.index') }}"   class="sd-nav-item {{ request()->routeIs('admin.directions.*') ? 'active' : '' }}"><i class="bi bi-person-workspace sd-nav-icon"></i><span>Directions</span></a>
            <a href="{{ route('admin.organs.index') }}"       class="sd-nav-item {{ request()->routeIs('admin.organs.*') ? 'active' : '' }}"><i class="bi bi-people sd-nav-icon"></i><span>Organes</span></a>
        </div>
        @endcan

        {{-- Sessions & Décisions --}}
        @canany(['session.manage', 'decision.manage'])
        <div class="sd-nav-label">Décisions</div>
        @endcanany

        @can('session.manage')
        <a href="{{ route('admin.sessions.index') }}"
           class="sd-nav-item {{ request()->routeIs('admin.sessions.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-event sd-nav-icon"></i>
            <span>Sessions</span>
        </a>
        @endcan

        @can('decision.manage')
        <a href="{{ route('admin.decisions.index') }}"
           class="sd-nav-item {{ request()->routeIs('admin.decisions.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text sd-nav-icon"></i>
            <span>Décisions</span>
        </a>
        @endcan

        {{-- Planification --}}
        @can('planning.manage')
        <div class="sd-nav-label">Planification</div>
        <button class="sd-nav-item" data-bs-toggle="collapse" data-bs-target="#navPlan" aria-expanded="{{ request()->routeIs('admin.planning.*','admin.action-plans.*','admin.axes.*','admin.plan-actions.*','admin.activities.*','admin.milestones.*','admin.deliverables.*') ? 'true' : 'false' }}">
            <i class="bi bi-kanban sd-nav-icon"></i>
            <span>Planification</span>
            <i class="bi bi-chevron-right sd-nav-arrow"></i>
        </button>
        <div class="collapse sd-submenu {{ request()->routeIs('admin.planning.*','admin.action-plans.*','admin.axes.*','admin.plan-actions.*','admin.activities.*','admin.milestones.*','admin.deliverables.*') ? 'show' : '' }}" id="navPlan">
            <a href="{{ route('admin.planning.dashboard') }}"   class="sd-nav-item {{ request()->routeIs('admin.planning.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 sd-nav-icon"></i><span>Tableau de bord</span></a>
            <a href="{{ route('admin.planning.gantt') }}"       class="sd-nav-item {{ request()->routeIs('admin.planning.gantt') ? 'active' : '' }}"><i class="bi bi-bar-chart-steps sd-nav-icon"></i><span>Gantt</span></a>
            <a href="{{ route('admin.planning.tableau') }}"     class="sd-nav-item {{ request()->routeIs('admin.planning.tableau') ? 'active' : '' }}"><i class="bi bi-table sd-nav-icon"></i><span>Tableau analytique</span></a>
            <a href="{{ route('admin.action-plans.index') }}"   class="sd-nav-item {{ request()->routeIs('admin.action-plans.*') ? 'active' : '' }}"><i class="bi bi-journal-richtext sd-nav-icon"></i><span>Plans d'action</span></a>
            <a href="{{ route('admin.axes.index') }}"           class="sd-nav-item {{ request()->routeIs('admin.axes.*') ? 'active' : '' }}"><i class="bi bi-diagram-2 sd-nav-icon"></i><span>Axes stratégiques</span></a>
            <a href="{{ route('admin.plan-actions.index') }}"   class="sd-nav-item {{ request()->routeIs('admin.plan-actions.*') ? 'active' : '' }}"><i class="bi bi-check2-square sd-nav-icon"></i><span>Actions</span></a>
            <a href="{{ route('admin.activities.index') }}"     class="sd-nav-item {{ request()->routeIs('admin.activities.*') ? 'active' : '' }}"><i class="bi bi-activity sd-nav-icon"></i><span>Activités</span></a>
            <a href="{{ route('admin.milestones.index') }}"     class="sd-nav-item {{ request()->routeIs('admin.milestones.*') ? 'active' : '' }}"><i class="bi bi-flag-fill sd-nav-icon"></i><span>Jalons</span></a>
            <a href="{{ route('admin.deliverables.index') }}"   class="sd-nav-item {{ request()->routeIs('admin.deliverables.*') ? 'active' : '' }}"><i class="bi bi-box-seam sd-nav-icon"></i><span>Livrables</span></a>
        </div>
        @endcan

        {{-- Exécution --}}
        @canany(['assignment.manage', 'operational.manage'])
        <div class="sd-nav-label">Exécution</div>
        @endcanany

        @can('assignment.manage')
        <a href="{{ route('admin.assignments.index') }}"
           class="sd-nav-item {{ request()->routeIs('admin.assignments.*') ? 'active' : '' }}">
            <i class="bi bi-person-check sd-nav-icon"></i>
            <span>Affectations</span>
        </a>
        @endcan

        @can('operational.manage')
        <a href="{{ route('admin.operational-updates.index') }}"
           class="sd-nav-item {{ request()->routeIs('admin.operational-updates.*') ? 'active' : '' }}">
            <i class="bi bi-graph-up-arrow sd-nav-icon"></i>
            <span>Suivi opérationnel</span>
        </a>
        @endcan

        {{-- Qualité --}}
        @canany(['validation.manage', 'validation.approve', 'document.manage', 'document.read'])
        <div class="sd-nav-label">Qualité</div>
        @endcanany

        @canany(['validation.manage', 'validation.approve'])
        <a href="{{ route('admin.validations.index') }}"
           class="sd-nav-item {{ request()->routeIs('admin.validations.*') ? 'active' : '' }}">
            <i class="bi bi-patch-check sd-nav-icon"></i>
            <span>Validations</span>
        </a>
        @endcanany

        @canany(['document.manage', 'document.read'])
        <a href="{{ route('admin.documents.index') }}"
           class="sd-nav-item {{ request()->routeIs('admin.documents.*') ? 'active' : '' }}">
            <i class="bi bi-folder2-open sd-nav-icon"></i>
            <span>Documents</span>
        </a>
        @endcanany

        {{-- Rapports --}}
        @can('report.generate')
        <div class="sd-nav-label">Rapports</div>
        <a href="{{ route('admin.reports.index') }}"
           class="sd-nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line sd-nav-icon"></i>
            <span>Rapports</span>
        </a>
        @endcan

        {{-- Administration --}}
        @canany(['users.manage', 'roles.manage', 'audit.read', 'settings.manage', 'notification.read'])
        <div class="sd-nav-label">Administration</div>
        @endcanany

        @can('users.manage')
        <a href="{{ route('admin.users.index') }}"
           class="sd-nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill sd-nav-icon"></i>
            <span>Utilisateurs</span>
        </a>
        @endcan

        @can('roles.manage')
        <a href="{{ route('admin.roles.index') }}"
           class="sd-nav-item {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
            <i class="bi bi-shield-lock sd-nav-icon"></i>
            <span>Rôles & Permissions</span>
        </a>
        @endcan

        @can('notification.read')
        <a href="{{ route('admin.notifications.index') }}"
           class="sd-nav-item {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
            <i class="bi bi-bell sd-nav-icon"></i>
            <span>Notifications</span>
        </a>
        @endcan

        @can('audit.read')
        <a href="{{ route('admin.audit.index') }}"
           class="sd-nav-item {{ request()->routeIs('admin.audit.*') ? 'active' : '' }}">
            <i class="bi bi-shield-check sd-nav-icon"></i>
            <span>Journal d'audit</span>
        </a>
        @endcan

        @can('settings.manage')
        <a href="{{ route('admin.settings.index') }}"
           class="sd-nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear sd-nav-icon"></i>
            <span>Paramètres</span>
        </a>
        @endcan

    </nav>

    {{-- Sidebar footer --}}
    <div class="sd-sidebar-footer">
        <div class="sd-user-info">
            <div class="sd-user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}</div>
            <div style="overflow:hidden;">
                <div class="sd-user-name">{{ auth()->user()->name }}</div>
                <div class="sd-user-role">{{ auth()->user()->roles->first()?->name ?? 'Utilisateur' }}</div>
            </div>
        </div>
    </div>

</aside>

{{-- ════════════════════════════════════════════════════════
     TOPBAR
     ════════════════════════════════════════════════════════ --}}
<header id="sd-topbar">

    {{-- Toggle --}}
    <button class="sd-topbar-toggle" id="sdSidebarToggle" title="Menu">
        <i class="bi bi-list"></i>
    </button>

    {{-- Breadcrumb --}}
    <div class="sd-breadcrumb d-none d-md-block">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bi bi-house-fill"></i></a></li>
                @yield('breadcrumb')
            </ol>
        </nav>
    </div>

    {{-- Actions --}}
    <div class="sd-topbar-actions">

        {{-- Notifications --}}
        @can('notification.read')
        <div class="dropdown">
            <button class="sd-icon-btn" data-bs-toggle="dropdown" title="Notifications" aria-label="Notifications">
                <i class="bi bi-bell"></i>
                @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
                @if($unreadCount > 0)
                    <span class="badge-dot"></span>
                @endif
            </button>
            <div class="dropdown-menu dropdown-menu-end" style="min-width:320px; max-height:420px; overflow-y:auto;">
                <h6 class="dropdown-header d-flex align-items-center justify-content-between">
                    <span>Notifications</span>
                    @if($unreadCount > 0)
                        <span class="badge bg-danger rounded-pill">{{ $unreadCount }}</span>
                    @endif
                </h6>
                @forelse(auth()->user()->notifications->take(6) as $notif)
                    <a href="{{ route('admin.notifications.index') }}"
                       class="notif-list-item text-decoration-none {{ is_null($notif->read_at) ? 'notif-unread' : '' }}">
                        <div class="notif-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-bell-fill"></i>
                        </div>
                        <div class="notif-body">
                            <div class="notif-title">{{ \Illuminate\Support\Str::limit($notif->data['title'] ?? 'Notification', 48) }}</div>
                            <div class="notif-meta">{{ $notif->created_at->diffForHumans() }}</div>
                        </div>
                    </a>
                @empty
                    <div class="px-3 py-3 text-center text-secondary" style="font-size:.8rem">
                        <i class="bi bi-bell-slash d-block fs-4 mb-1 text-muted"></i>
                        Aucune notification
                    </div>
                @endforelse
                <div class="dropdown-divider m-0"></div>
                <a href="{{ route('admin.notifications.index') }}" class="dropdown-item text-center text-primary fw-600 py-2">
                    Voir toutes les notifications
                </a>
            </div>
        </div>
        @endcan

        <div class="sd-topbar-divider"></div>

        {{-- User dropdown --}}
        <div class="dropdown">
            <button class="sd-user-btn" data-bs-toggle="dropdown" aria-label="Mon compte">
                <div class="sd-user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}</div>
                <span class="sd-user-name d-none d-lg-inline">{{ Str::words(auth()->user()->name, 2, '') }}</span>
                <i class="bi bi-chevron-down fs-12 text-muted"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><h6 class="dropdown-header">{{ auth()->user()->email }}</h6></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="#">
                        <i class="bi bi-person me-2 text-muted"></i>Mon profil
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        <i class="bi bi-gear me-2 text-muted"></i>Préférences
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                        </button>
                    </form>
                </li>
            </ul>
        </div>

    </div>
</header>

{{-- ════════════════════════════════════════════════════════
     MAIN CONTENT
     ════════════════════════════════════════════════════════ --}}
<div id="sd-main">
    <main class="sd-content">

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="alert alert-success sd-alert alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-check-circle-fill sd-alert-icon"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger sd-alert alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill sd-alert-icon"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('status'))
            <div class="alert alert-info sd-alert alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-info-circle-fill sd-alert-icon"></i>
                <div>{{ session('status') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger sd-alert alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-exclamation-circle-fill sd-alert-icon"></i>
                <div>
                    <strong>Erreurs de validation :</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')

    </main>
</div>

@stack('scripts')
<script>
(function () {
    const toggle   = document.getElementById('sdSidebarToggle');
    const overlay  = document.getElementById('sdOverlay');
    const isMobile = () => window.innerWidth < 992;

    function openSidebar()  { document.body.classList.add('sidebar-open'); }
    function closeSidebar() { document.body.classList.remove('sidebar-open'); }
    function collapseDesktop() {
        document.body.classList.toggle('sidebar-collapsed');
        localStorage.setItem('sd_collapsed', document.body.classList.contains('sidebar-collapsed') ? '1' : '0');
    }

    if (localStorage.getItem('sd_collapsed') === '1' && !isMobile()) {
        document.body.classList.add('sidebar-collapsed');
    }

    if (toggle) {
        toggle.addEventListener('click', () => {
            if (isMobile()) {
                document.body.classList.contains('sidebar-open') ? closeSidebar() : openSidebar();
            } else {
                collapseDesktop();
            }
        });
    }
    if (overlay) overlay.addEventListener('click', closeSidebar);
})();
</script>
</body>
</html>
