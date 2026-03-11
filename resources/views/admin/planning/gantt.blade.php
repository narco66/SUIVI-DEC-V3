@extends('layouts.app')

@section('title', 'Diagramme de Gantt')

@section('breadcrumb')
    <span class="text-muted">Planification</span>
    <i class="bi bi-chevron-right mx-1 text-muted" style="font-size:.7rem"></i>
    <span>Gantt</span>
@endsection

@section('content')
@include('admin.planning._nav')

{{-- En-tête + sélecteur de plan --}}
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h1 class="h4 mb-0 fw-700">Diagramme de Gantt stratégique</h1>
        <p class="text-muted mb-0" style="font-size:.85rem">Visualisation temporelle des activités par axe</p>
    </div>
    <form method="GET" action="{{ route('admin.planning.gantt') }}" class="d-flex align-items-center gap-2">
        <label class="form-label mb-0 text-muted small">Plan :</label>
        <select name="plan_id" class="form-select form-select-sm" style="min-width:220px" onchange="this.form.submit()">
            @foreach($plans as $plan)
                <option value="{{ $plan->id }}" @selected($plan->id == $selectedPlan?->id)>
                    {{ $plan->title }}
                    @if($plan->decision) ({{ $plan->decision->code }}) @endif
                </option>
            @endforeach
        </select>
    </form>
</div>

@if(!$selectedPlan)
    <div class="sd-empty-state">
        <div class="sd-empty-icon"><i class="bi bi-bar-chart-steps"></i></div>
        <h5>Aucun plan d'action disponible</h5>
        <p>Créez un plan d'action pour visualiser le Gantt.</p>
        <a href="{{ route('admin.action-plans.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Créer un plan
        </a>
    </div>
@else

{{-- Méta du plan sélectionné --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2 px-3">
        <div class="row g-3 align-items-center">
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-3">
                    <div>
                        <div class="fw-600">{{ $selectedPlan->title }}</div>
                        @if($selectedPlan->decision)
                            <div class="text-muted" style="font-size:.8rem">
                                <i class="bi bi-link-45deg"></i>
                                Décision {{ $selectedPlan->decision->code }}
                            </div>
                        @endif
                    </div>
                    <x-status-badge :status="$selectedPlan->status" type="decision" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex gap-4 flex-wrap" style="font-size:.82rem;color:#6c757d">
                    <span><i class="bi bi-diagram-3 me-1"></i>{{ $selectedPlan->axes->count() }} axes</span>
                    <span><i class="bi bi-list-task me-1"></i>{{ $selectedPlan->axes->sum(fn($a) => $a->actions->count()) }} actions</span>
                    <span><i class="bi bi-activity me-1"></i>{{ $selectedPlan->axes->flatMap(fn($a) => $a->actions->flatMap(fn($b) => $b->activities))->count() }} activités</span>
                    @if($activitiesWithoutDates > 0)
                        <span class="text-warning">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            {{ $activitiesWithoutDates }} sans dates
                        </span>
                    @endif
                    @if($selectedPlan->start_date || $selectedPlan->end_date)
                        <span>
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $selectedPlan->start_date?->format('d/m/Y') }} – {{ $selectedPlan->end_date?->format('d/m/Y') }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Légende des statuts --}}
<div class="d-flex flex-wrap gap-3 mb-3" style="font-size:.8rem">
    @foreach([
        ['active',    '#0d6efd', 'Actif'],
        ['completed', '#198754', 'Achevé'],
        ['blocked',   '#dc3545', 'Bloqué'],
        ['cancelled', '#adb5bd', 'Annulé'],
        ['draft',     '#fd7e14', 'Brouillon'],
    ] as [$key, $color, $label])
        <span class="d-flex align-items-center gap-1">
            <span class="rounded-1" style="width:16px;height:10px;background:{{ $color }};display:inline-block"></span>
            {{ $label }}
        </span>
    @endforeach
</div>

{{-- Chart Gantt --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-2">
        @if(empty($ganttSeries))
            <div class="sd-empty-state py-5">
                <div class="sd-empty-icon"><i class="bi bi-calendar3"></i></div>
                <h5>Aucune activité avec des dates</h5>
                <p>Renseignez des dates de début et de fin sur les activités pour les afficher dans le Gantt.</p>
                <a href="{{ route('admin.activities.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-pencil me-1"></i>Gérer les activités
                </a>
            </div>
        @else
            <div id="ganttChart" style="min-height:{{ max(300, count($ganttSeries) * 80) }}px"></div>
        @endif
    </div>
</div>

{{-- Table récapitulative des activités sans dates --}}
@if($activitiesWithoutDates > 0)
    <div class="alert alert-warning d-flex align-items-center gap-2 mt-3">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
            <strong>{{ $activitiesWithoutDates }} activité(s)</strong> n'ont pas de dates définies et n'apparaissent pas dans le diagramme.
            <a href="{{ route('admin.activities.index') }}" class="alert-link">Gérer les activités</a>
        </div>
    </div>
@endif

@endif
@endsection

@push('scripts')
@if($selectedPlan && !empty($ganttSeries))
<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const renderGantt = function () {
        if (! window.ApexCharts) {
            return;
        }

        const chartContainer = document.getElementById('ganttChart');
        if (! chartContainer || chartContainer.dataset.rendered === '1') {
            return;
        }

        const ganttSeries = @json($ganttSeries);

        const options = {
            chart: {
                type: 'rangeBar',
                height: Math.max(300, ganttSeries.length * 80),
                fontFamily: 'inherit',
                toolbar: {
                    show: true,
                    tools: { download: true, zoom: true, pan: true, reset: true },
                },
                zoom: { enabled: true },
            },
            series: ganttSeries,
            plotOptions: {
                bar: {
                    horizontal: true,
                    barHeight: '70%',
                    borderRadius: 3,
                    rangeBarGroupRows: false,
                },
            },
            xaxis: {
                type: 'datetime',
                labels: {
                    datetimeFormatter: { month: "MMM 'yy", day: 'dd MMM' },
                    style: { fontSize: '11px' },
                },
            },
            yaxis: {
                labels: {
                    style: { fontSize: '11px' },
                    maxWidth: 200,
                },
            },
            grid: {
                borderColor: '#e9ecef',
                xaxis: { lines: { show: true } },
                yaxis: { lines: { show: false } },
            },
            tooltip: {
                custom: function ({ seriesIndex, dataPointIndex, w }) {
                    const d = w.config.series[seriesIndex].data[dataPointIndex];
                    const startMs = d.y[0];
                    const endMs = d.y[1];
                    const start = new Date(startMs).toLocaleDateString('fr-FR');
                    const end = new Date(endMs).toLocaleDateString('fr-FR');
                    const meta = d.meta || {};
                    const statusBg = {
                        active: '#0d6efd', completed: '#198754', blocked: '#dc3545',
                        cancelled: '#adb5bd', draft: '#fd7e14', in_progress: '#fd7e14',
                    };
                    const statusLabel = {
                        active: 'Actif', completed: 'Achevé', blocked: 'Bloqué',
                        cancelled: 'Annulé', draft: 'Brouillon', in_progress: 'En cours',
                    };

                    return `<div class="p-2" style="font-size:12px;min-width:200px">
                        <div class="fw-600 mb-1">${d.x}</div>
                        ${meta.code ? `<div class="text-muted mb-1">Code : <strong>${meta.code}</strong></div>` : ''}
                        ${meta.action ? `<div class="text-muted mb-1">Action : ${meta.action}</div>` : ''}
                        <div class="mb-1">
                            <span class="badge" style="background:${statusBg[meta.status] || '#adb5bd'}">${statusLabel[meta.status] || meta.status}</span>
                        </div>
                        <div class="mb-1">Progression : <strong>${meta.progress || 0}%</strong></div>
                        <div class="text-muted">${start} -> ${end}</div>
                    </div>`;
                },
            },
            legend: {
                position: 'top',
                horizontalAlign: 'left',
                fontSize: '12px',
                markers: { radius: 2 },
            },
            dataLabels: {
                enabled: true,
                formatter: (val, opts) => {
                    const meta = opts.w.config.series[opts.seriesIndex].data[opts.dataPointIndex].meta || {};
                    return (meta.progress || 0) + '%';
                },
                style: { fontSize: '10px', fontWeight: '600' },
            },
            responsive: [{
                breakpoint: 768,
                options: {
                    chart: { height: Math.max(400, ganttSeries.length * 60) },
                    dataLabels: { enabled: false },
                },
            }],
        };

        chartContainer.dataset.rendered = '1';
        new ApexCharts(chartContainer, options).render();
    };

    renderGantt();
    window.addEventListener('load', renderGantt, { once: true });
});
</script>
@endif
@endpush

