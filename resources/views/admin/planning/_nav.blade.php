<nav class="sd-subnav mb-4">
    <a class="sd-subnav-link {{ request()->routeIs('admin.planning.dashboard') ? 'active' : '' }}"
       href="{{ route('admin.planning.dashboard') }}">
        <i class="bi bi-speedometer2 me-1"></i>Tableau de bord
    </a>
    <a class="sd-subnav-link {{ request()->routeIs('admin.planning.gantt') ? 'active' : '' }}"
       href="{{ route('admin.planning.gantt') }}">
        <i class="bi bi-bar-chart-steps me-1"></i>Gantt
    </a>
    <a class="sd-subnav-link {{ request()->routeIs('admin.planning.tableau') ? 'active' : '' }}"
       href="{{ route('admin.planning.tableau') }}">
        <i class="bi bi-table me-1"></i>Tableau analytique
    </a>
    <span class="sd-subnav-divider"></span>
    <a class="sd-subnav-link {{ request()->routeIs('admin.action-plans.*') ? 'active' : '' }}"
       href="{{ route('admin.action-plans.index') }}">
        <i class="bi bi-journals me-1"></i>Plans d'action
    </a>
    <a class="sd-subnav-link {{ request()->routeIs('admin.axes.*') ? 'active' : '' }}"
       href="{{ route('admin.axes.index') }}">
        <i class="bi bi-diagram-3 me-1"></i>Axes
    </a>
    <a class="sd-subnav-link {{ request()->routeIs('admin.plan-actions.*') ? 'active' : '' }}"
       href="{{ route('admin.plan-actions.index') }}">
        <i class="bi bi-list-task me-1"></i>Actions
    </a>
    <a class="sd-subnav-link {{ request()->routeIs('admin.activities.*') ? 'active' : '' }}"
       href="{{ route('admin.activities.index') }}">
        <i class="bi bi-activity me-1"></i>Activités
    </a>
    <a class="sd-subnav-link {{ request()->routeIs('admin.milestones.*') ? 'active' : '' }}"
       href="{{ route('admin.milestones.index') }}">
        <i class="bi bi-flag me-1"></i>Jalons
    </a>
    <a class="sd-subnav-link {{ request()->routeIs('admin.deliverables.*') ? 'active' : '' }}"
       href="{{ route('admin.deliverables.index') }}">
        <i class="bi bi-file-earmark-check me-1"></i>Livrables
    </a>
</nav>
