@extends('layouts.app')

@section('title', 'Hub de planification stratégique')

@section('breadcrumb')
    <span class="text-muted">Planification</span>
    <i class="bi bi-chevron-right mx-1 text-muted" style="font-size:.7rem"></i>
    <span>Tableau de bord</span>
@endsection

@section('content')
@include('admin.planning._nav')

{{-- En-tête --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h4 mb-0 fw-700">Hub de planification stratégique</h1>
        <p class="text-muted mb-0" style="font-size:.85rem">Vue d'ensemble de l'exécution des plans d'action</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.planning.gantt') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-bar-chart-steps me-1"></i>Gantt
        </a>
        <a href="{{ route('admin.planning.tableau') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-table me-1"></i>Tableau
        </a>
        <a href="{{ route('admin.action-plans.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Nouveau plan
        </a>
    </div>
</div>

{{-- KPIs --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="kpi-card kpi-blue">
            <div class="kpi-icon"><i class="bi bi-journals"></i></div>
            <div class="kpi-value">{{ $kpis['plans'] }}</div>
            <div class="kpi-label">Plans d'action</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="kpi-card kpi-purple">
            <div class="kpi-icon"><i class="bi bi-diagram-3"></i></div>
            <div class="kpi-value">{{ $kpis['axes'] }}</div>
            <div class="kpi-label">Axes stratégiques</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="kpi-card kpi-teal">
            <div class="kpi-icon"><i class="bi bi-list-task"></i></div>
            <div class="kpi-value">{{ $kpis['actions'] }}</div>
            <div class="kpi-label">Actions</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="kpi-card kpi-orange">
            <div class="kpi-icon"><i class="bi bi-activity"></i></div>
            <div class="kpi-value">{{ $kpis['activities'] }}</div>
            <div class="kpi-label">Activités</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="kpi-card kpi-green">
            <div class="kpi-icon"><i class="bi bi-flag"></i></div>
            <div class="kpi-value">{{ $kpis['milestones'] }}</div>
            <div class="kpi-label">Jalons</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="kpi-card kpi-gold">
            <div class="kpi-icon"><i class="bi bi-file-earmark-check"></i></div>
            <div class="kpi-value">{{ $kpis['deliverables'] }}</div>
            <div class="kpi-label">Livrables</div>
        </div>
    </div>
</div>

{{-- Progression globale --}}
<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="card-title mb-3 fw-600">
                    <i class="bi bi-graph-up me-2 text-primary"></i>Progression par axe stratégique
                </h6>
                <p class="text-muted mb-2" style="font-size:.78rem">
                    Les 12 axes les plus actifs (nombre d'activites), classes par avancement.
                </p>
                <div id="axesProgressChart" style="min-height:220px"></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="card-title mb-1 fw-600">
                    <i class="bi bi-speedometer2 me-2 text-primary"></i>Progression globale
                </h6>
                <div class="text-center my-3">
                    <div style="font-size:3rem;font-weight:700;color:var(--sd-primary);line-height:1">
                        {{ $globalProgress }}<span style="font-size:1.5rem">%</span>
                    </div>
                    <div class="text-muted" style="font-size:.82rem">Taux moyen d'avancement</div>
                </div>
                <div class="progress mb-3" style="height:10px;border-radius:5px">
                    <div class="progress-bar" style="width:{{ $globalProgress }}%;background:var(--sd-primary)"></div>
                </div>
                <hr class="my-2">
                <div class="d-flex justify-content-between small text-muted">
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i>Achevées</span>
                    <strong>{{ $activitiesCompleted }}</strong>
                </div>
                <div class="d-flex justify-content-between small text-muted mt-1">
                    <span><i class="bi bi-x-octagon-fill text-danger me-1"></i>Bloquées</span>
                    <strong>{{ $activitiesBlocked }}</strong>
                </div>

                <hr class="my-2">
                <h6 class="fw-600 mb-2" style="font-size:.8rem">Plans par statut</h6>
                <div id="planStatusChart" style="min-height:120px"></div>
            </div>
        </div>
    </div>
</div>

{{-- Activités par statut + Livrables --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="card-title fw-600 mb-3">
                    <i class="bi bi-pie-chart me-2 text-primary"></i>Activités par statut
                </h6>
                <div id="activityStatusChart" style="min-height:180px"></div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="card-title fw-600 mb-3">
                    <i class="bi bi-file-earmark-check me-2 text-primary"></i>Livrables par statut
                </h6>
                <div id="deliverableStatusChart" style="min-height:180px"></div>
            </div>
        </div>
    </div>
</div>

{{-- Alertes & Jalons --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-2">
                <h6 class="mb-0 fw-600">
                    <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>Activités en retard
                </h6>
                <a href="{{ route('admin.planning.tableau', ['delayed' => '1']) }}" class="btn btn-sm btn-outline-danger" style="font-size:.75rem">
                    Voir tout
                </a>
            </div>
            <div class="card-body p-0">
                @forelse($delayedActivities as $activity)
                    <div class="d-flex align-items-start p-3 border-bottom">
                        <div class="flex-shrink-0 me-3">
                            <span class="badge bg-danger-subtle text-danger rounded-pill" style="font-size:.7rem;min-width:2.5rem">
                                {{ $activity->end_date?->diffInDays(now()) }}j
                            </span>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-500 text-truncate" style="font-size:.85rem">{{ $activity->title }}</div>
                            <div class="text-muted" style="font-size:.75rem">
                                {{ $activity->action?->axis?->actionPlan?->title }}
                                &rsaquo; {{ $activity->action?->title }}
                            </div>
                            <div class="mt-1">
                                <div class="progress" style="height:4px;width:80px;display:inline-flex">
                                    <div class="progress-bar bg-danger" style="width:{{ $activity->progress_rate }}%"></div>
                                </div>
                                <span class="ms-1 text-muted" style="font-size:.72rem">{{ $activity->progress_rate }}%</span>
                            </div>
                        </div>
                        <div class="flex-shrink-0 ms-2 text-end">
                            <div class="text-danger" style="font-size:.75rem">
                                <i class="bi bi-calendar-x"></i>
                                {{ $activity->end_date?->format('d/m/Y') }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-check-circle" style="font-size:1.5rem;color:#198754"></i>
                        <p class="mb-0 mt-1" style="font-size:.85rem">Aucune activité en retard</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-2">
                <h6 class="mb-0 fw-600">
                    <i class="bi bi-flag-fill text-warning me-2"></i>Jalons imminents <small class="text-muted fw-normal">(14 jours)</small>
                </h6>
                <a href="{{ route('admin.milestones.index') }}" class="btn btn-sm btn-outline-warning" style="font-size:.75rem">
                    Voir tout
                </a>
            </div>
            <div class="card-body p-0">
                @forelse($imminentMilestones as $milestone)
                    <div class="d-flex align-items-start p-3 border-bottom">
                        <div class="flex-shrink-0 me-3">
                            <span class="badge bg-warning-subtle text-warning rounded-pill" style="font-size:.7rem;min-width:2.5rem">
                                J-{{ now()->diffInDays($milestone->expected_date) }}
                            </span>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-500 text-truncate" style="font-size:.85rem">{{ $milestone->title }}</div>
                            <div class="text-muted" style="font-size:.75rem">
                                {{ $milestone->activity?->action?->axis?->title }}
                                &rsaquo; {{ $milestone->activity?->title }}
                            </div>
                        </div>
                        <div class="flex-shrink-0 ms-2 text-end">
                            <div class="text-warning" style="font-size:.75rem">
                                <i class="bi bi-calendar-event"></i>
                                {{ $milestone->expected_date?->format('d/m/Y') }}
                            </div>
                            <x-status-badge :status="$milestone->status" type="decision" />
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-calendar-check" style="font-size:1.5rem;color:#198754"></i>
                        <p class="mb-0 mt-1" style="font-size:.85rem">Aucun jalon imminent</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Plans récents --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-2">
        <h6 class="mb-0 fw-600"><i class="bi bi-journals me-2 text-primary"></i>Plans d'action récents</h6>
        <a href="{{ route('admin.action-plans.index') }}" class="btn btn-sm btn-outline-primary" style="font-size:.75rem">Gérer</a>
    </div>
    <div class="card-body p-0">
        <div class="sd-table-wrap">
            <table class="sd-table">
                <thead>
                    <tr>
                        <th>Plan d'action</th>
                        <th>Décision liée</th>
                        <th>Axes</th>
                        <th>Statut</th>
                        <th>Période</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentPlans as $plan)
                        <tr>
                            <td>
                                <a href="{{ route('admin.action-plans.show', $plan) }}"
                                   class="fw-500 text-decoration-none text-dark">
                                    {{ $plan->title }}
                                </a>
                            </td>
                            <td>
                                @if($plan->decision)
                                    <span class="td-code">{{ $plan->decision->code }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary rounded-pill">{{ $plan->axes_count }}</span>
                            </td>
                            <td><x-status-badge :status="$plan->status" type="decision" /></td>
                            <td style="font-size:.8rem;white-space:nowrap">
                                @if($plan->start_date || $plan->end_date)
                                    <i class="bi bi-calendar3 me-1 text-muted"></i>
                                    {{ $plan->start_date?->format('d/m/Y') }} – {{ $plan->end_date?->format('d/m/Y') }}
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.action-plans.show', $plan) }}" class="btn-icon" title="Détail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.action-plans.edit', $plan) }}" class="btn-icon" title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">Aucun plan d'action créé.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const renderPlanningCharts = function () {
        if (! window.ApexCharts) {
            return;
        }

        const axesContainer = document.getElementById('axesProgressChart');
        if (! axesContainer || axesContainer.dataset.rendered === '1') {
            return;
        }

        const primary = '#1B3A6B';
        const gold = '#C8A951';
        const statusColors = {
            draft: '#adb5bd',
            active: '#1B3A6B',
            in_progress: '#fd7e14',
            completed: '#198754',
            cancelled: '#adb5bd',
            blocked: '#dc3545',
        };
        const statusLabels = {
            draft: 'Brouillon',
            active: 'Actif',
            in_progress: 'En cours',
            completed: 'Acheve',
            cancelled: 'Annule',
            blocked: 'Bloque',
            validated: 'Valide',
            pending_validation: 'En attente',
            pending: 'En attente',
        };

        const axesData = @json($axesProgress);
        if (axesData.length) {
            new ApexCharts(axesContainer, {
                chart: { type: 'bar', height: 220, toolbar: { show: false }, fontFamily: 'inherit' },
                plotOptions: { bar: { horizontal: true, barHeight: '52%', borderRadius: 4 } },
                colors: [primary],
                series: [{
                    name: 'Progression (%)',
                    data: axesData.map(a => ({ x: `${a.code} • ${a.activities} activites`, y: a.progress })),
                }],
                dataLabels: { enabled: true, formatter: v => v + '%', style: { fontSize: '11px' } },
                xaxis: { max: 100, labels: { formatter: v => v + '%', style: { fontSize: '11px' } } },
                yaxis: { labels: { style: { fontSize: '11px' } } },
                grid: { borderColor: '#e9ecef' },
                tooltip: { y: { formatter: v => v + '%' } },
            }).render();
        }

        const planContainer = document.getElementById('planStatusChart');
        const plansByStatus = @json($plansByStatus);
        const planKeys = Object.keys(plansByStatus);
        if (planContainer && planKeys.length) {
            new ApexCharts(planContainer, {
                chart: { type: 'donut', height: 140, fontFamily: 'inherit' },
                series: planKeys.map(k => plansByStatus[k]),
                labels: planKeys.map(k => statusLabels[k] || k),
                colors: planKeys.map(k => statusColors[k] || '#adb5bd'),
                legend: { show: false },
                dataLabels: { enabled: false },
                plotOptions: { pie: { donut: { size: '65%' } } },
                stroke: { width: 0 },
            }).render();
        }

        const activityContainer = document.getElementById('activityStatusChart');
        const actByStatus = @json($activityByStatus);
        const actKeys = Object.keys(actByStatus);
        if (activityContainer && actKeys.length) {
            new ApexCharts(activityContainer, {
                chart: { type: 'bar', height: 180, toolbar: { show: false }, fontFamily: 'inherit' },
                plotOptions: { bar: { columnWidth: '55%', borderRadius: 4 } },
                colors: actKeys.map(k => statusColors[k] || '#adb5bd'),
                series: [{ name: 'Activites', data: actKeys.map(k => actByStatus[k]) }],
                xaxis: { categories: actKeys.map(k => statusLabels[k] || k), labels: { style: { fontSize: '11px' } } },
                dataLabels: { enabled: true, style: { fontSize: '11px' } },
                legend: { show: false },
                grid: { borderColor: '#e9ecef' },
            }).render();
        }

        const deliverableContainer = document.getElementById('deliverableStatusChart');
        const deliv = @json($deliverableStats);
        const delivKeys = Object.keys(deliv);
        if (deliverableContainer && delivKeys.length) {
            new ApexCharts(deliverableContainer, {
                chart: { type: 'bar', height: 180, toolbar: { show: false }, fontFamily: 'inherit' },
                plotOptions: { bar: { columnWidth: '55%', borderRadius: 4 } },
                colors: delivKeys.map(k => statusColors[k] || gold),
                series: [{ name: 'Livrables', data: delivKeys.map(k => deliv[k]) }],
                xaxis: { categories: delivKeys.map(k => statusLabels[k] || k), labels: { style: { fontSize: '11px' } } },
                dataLabels: { enabled: true, style: { fontSize: '11px' } },
                legend: { show: false },
                grid: { borderColor: '#e9ecef' },
            }).render();
        }

        axesContainer.dataset.rendered = '1';
    };

    renderPlanningCharts();
    window.addEventListener('load', renderPlanningCharts, { once: true });
});
</script>
@endpush

