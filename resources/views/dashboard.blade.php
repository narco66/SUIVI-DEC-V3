@extends('layouts.app')
@section('title', 'Tableau de bord')

@section('breadcrumb')
    <li class="breadcrumb-item active">Tableau de bord</li>
@endsection

@section('content')

{{-- ── Bandeau d'accueil ──────────────────────────────────────────── --}}
<div class="sd-welcome-bar">
    <div class="sd-welcome-title">
        <i class="bi bi-speedometer2 me-2"></i>Tableau de bord — SUIVI-DEC
    </div>
    <div class="sd-welcome-sub">Pilotage multi-niveaux de la mise en œuvre des décisions communautaires CEEAC</div>
    <div class="sd-welcome-date">
        <i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l d F Y') }}
        &nbsp;·&nbsp;
        <i class="bi bi-person me-1"></i>{{ auth()->user()->name }}
        &nbsp;·&nbsp;
        <i class="bi bi-shield me-1"></i>{{ auth()->user()->roles->first()?->name ?? 'Utilisateur' }}
    </div>
</div>

{{-- ── KPI Cards ────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">

    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card kpi-blue">
            <div class="kpi-icon"><i class="bi bi-file-earmark-text-fill"></i></div>
            <div class="kpi-body">
                <div class="kpi-label">Décisions</div>
                <div class="kpi-value">{{ number_format($kpis['decisions']) }}</div>
                <div class="kpi-trend neutral"><i class="bi bi-dash"></i> Total enregistrées</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card kpi-orange">
            <div class="kpi-icon"><i class="bi bi-graph-up-arrow"></i></div>
            <div class="kpi-body">
                <div class="kpi-label">Suivis opérationnels</div>
                <div class="kpi-value">{{ number_format($kpis['operational_updates']) }}</div>
                <div class="kpi-trend neutral"><i class="bi bi-dash"></i> Mises à jour</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card kpi-purple">
            <div class="kpi-icon"><i class="bi bi-patch-check-fill"></i></div>
            <div class="kpi-body">
                <div class="kpi-label">Validations</div>
                <div class="kpi-value">{{ number_format($kpis['validations']) }}</div>
                <div class="kpi-trend neutral"><i class="bi bi-dash"></i> Demandes totales</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card kpi-teal">
            <div class="kpi-icon"><i class="bi bi-folder2-open"></i></div>
            <div class="kpi-body">
                <div class="kpi-label">Documents</div>
                <div class="kpi-value">{{ number_format($kpis['documents']) }}</div>
                <div class="kpi-trend neutral"><i class="bi bi-dash"></i> Pièces déposées</div>
            </div>
        </div>
    </div>

</div>

{{-- ── Progression moyenne ──────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="sd-card h-100">
            <div class="sd-card-header">
                <i class="bi bi-bar-chart-line text-primary"></i>
                <h6 class="sd-card-title">Avancement moyen — Décisions</h6>
            </div>
            <div class="sd-card-body">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <span class="fw-800" style="font-size:2rem;color:var(--sd-primary)">{{ $kpis['avg_decision_progress'] }}%</span>
                    <div class="flex-grow-1">
                        <div class="progress" style="height:10px;border-radius:99px;">
                            <div class="progress-bar bg-primary" style="width:{{ $kpis['avg_decision_progress'] }}%"></div>
                        </div>
                        <div class="fs-12 text-muted mt-1">Progression consolidée de toutes les décisions actives</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="sd-card h-100">
            <div class="sd-card-header">
                <i class="bi bi-activity text-orange" style="color:#fd7e14"></i>
                <h6 class="sd-card-title">Avancement moyen — Suivis opérationnels</h6>
            </div>
            <div class="sd-card-body">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <span class="fw-800" style="font-size:2rem;color:#fd7e14">{{ $kpis['avg_operational_progress'] }}%</span>
                    <div class="flex-grow-1">
                        <div class="progress" style="height:10px;border-radius:99px;">
                            <div class="progress-bar" style="width:{{ $kpis['avg_operational_progress'] }}%;background:#fd7e14;"></div>
                        </div>
                        <div class="fs-12 text-muted mt-1">Taux moyen des remontées d'information opérationnelles</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── Tendance mensuelle ───────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="sd-card">
            <div class="sd-card-header">
                <i class="bi bi-graph-up text-primary"></i>
                <h6 class="sd-card-title">Tendance mensuelle — 6 derniers mois</h6>
                <div class="sd-card-header-actions">
                    <span class="badge-status badge-active"><i class="bi bi-circle-fill" style="font-size:.5rem"></i> Décisions</span>
                    <span class="ms-1 badge-status badge-validated"><i class="bi bi-circle-fill" style="font-size:.5rem"></i> Validations</span>
                    <span class="ms-1 badge-status badge-in_progress"><i class="bi bi-circle-fill" style="font-size:.5rem"></i> Suivis</span>
                </div>
            </div>
            <div class="sd-card-body">
                <div class="chart-container" style="min-height:240px;">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── Vue Exécutive ────────────────────────────────────────── --}}
@if($canViewExecutive && $executive)
<div class="sd-section-title">
    <i class="bi bi-eye me-1"></i>Vue exécutive
</div>
<div class="row g-3 mb-4">

    <div class="col-lg-5">
        <div class="sd-card h-100">
            <div class="sd-card-header">
                <i class="bi bi-pie-chart-fill text-primary"></i>
                <h6 class="sd-card-title">Répartition des décisions par statut</h6>
            </div>
            <div class="sd-card-body">
                <div class="chart-container" style="min-height:220px;">
                    <canvas id="decisionStatusChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="sd-card h-100">
            <div class="sd-card-header">
                <i class="bi bi-bar-chart-fill text-purple" style="color:#6f42c1"></i>
                <h6 class="sd-card-title">Répartition des validations</h6>
            </div>
            <div class="sd-card-body">
                <div class="chart-container" style="min-height:220px;">
                    <canvas id="validationStatusChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Approval KPIs --}}
    @if(isset($executive['approvals']) || isset($executive['rejections']))
    <div class="col-md-6">
        <div class="kpi-card kpi-green">
            <div class="kpi-icon"><i class="bi bi-check-circle-fill"></i></div>
            <div class="kpi-body">
                <div class="kpi-label">Validations approuvées</div>
                <div class="kpi-value">{{ $executive['approvals'] ?? 0 }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="kpi-card kpi-red">
            <div class="kpi-icon"><i class="bi bi-x-circle-fill"></i></div>
            <div class="kpi-body">
                <div class="kpi-label">Validations rejetées</div>
                <div class="kpi-value">{{ $executive['rejections'] ?? 0 }}</div>
            </div>
        </div>
    </div>
    @endif

</div>
@endif

{{-- ── Vue Opérationnelle ───────────────────────────────────── --}}
@if($canViewOperational && $operational)
<div class="sd-section-title">
    <i class="bi bi-activity me-1"></i>Vue opérationnelle
</div>
<div class="row g-3 mb-4">

    <div class="col-lg-8">
        <div class="sd-card h-100">
            <div class="sd-card-header">
                <i class="bi bi-bar-chart text-teal" style="color:#0dcaf0"></i>
                <h6 class="sd-card-title">Statuts des suivis opérationnels</h6>
            </div>
            <div class="sd-card-body">
                <div class="chart-container" style="min-height:220px;">
                    <div id="operationalStatusChart"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="row g-3 h-100">
            <div class="col-12">
                <div class="kpi-card kpi-red h-auto" style="flex-direction:column;gap:.5rem;align-items:flex-start;">
                    <div class="d-flex align-items-center gap-2 w-100">
                        <div class="kpi-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
                        <div class="kpi-body">
                            <div class="kpi-label">Alertes critiques</div>
                            <div class="kpi-value">{{ $operational['critical_count'] }}</div>
                        </div>
                    </div>
                    @if($operational['critical_count'] > 0)
                        <div class="w-100">
                            <div class="progress" style="height:4px;border-radius:99px;">
                                <div class="progress-bar bg-danger" style="width:100%"></div>
                            </div>
                            <div class="fs-12 text-danger mt-1">Intervention requise</div>
                        </div>
                    @else
                        <div class="fs-12" style="color:#198754"><i class="bi bi-check-circle me-1"></i>Aucun blocage critique</div>
                    @endif
                </div>
            </div>
            <div class="col-12">
                <div class="kpi-card kpi-teal h-auto">
                    <div class="kpi-icon"><i class="bi bi-folder2-open"></i></div>
                    <div class="kpi-body">
                        <div class="kpi-label">Documents actifs</div>
                        <div class="kpi-value">{{ $operational['active_documents'] }}</div>
                        <div class="kpi-trend neutral"><i class="bi bi-dash"></i> Justificatifs déposés</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endif

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const bootCharts = function () {
        if (! window.Chart && ! window.ApexCharts) {
            return;
        }

    const palette = {
        blue:   '#1B3A6B',
        gold:   '#C8A951',
        green:  '#198754',
        orange: '#fd7e14',
        red:    '#dc3545',
        purple: '#6f42c1',
        teal:   '#0dcaf0',
        gray:   '#6c757d',
        cyan:   '#0d6efd',
    };

    const defaultFont = { family: "'Segoe UI', system-ui, sans-serif", size: 11 };
    if (window.Chart) {
        Chart.defaults.font = defaultFont;
        Chart.defaults.plugins.legend.labels.font = defaultFont;
    }

    /* ── Tendance mensuelle ── */
    const trendCtx = document.getElementById('trendChart');
    if (trendCtx && window.Chart) {
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: @json($trend['labels']),
                datasets: [
                    {
                        label: 'Décisions',
                        data: @json($trend['decisions']),
                        borderColor: palette.blue,
                        backgroundColor: 'rgba(27,58,107,.1)',
                        tension: .4, fill: true, pointRadius: 4,
                        pointBackgroundColor: palette.blue,
                    },
                    {
                        label: 'Validations',
                        data: @json($trend['validations']),
                        borderColor: palette.green,
                        backgroundColor: 'rgba(25,135,84,.08)',
                        tension: .4, fill: true, pointRadius: 4,
                        pointBackgroundColor: palette.green,
                    },
                    {
                        label: 'Suivis',
                        data: @json($trend['updates']),
                        borderColor: palette.orange,
                        backgroundColor: 'rgba(253,126,20,.08)',
                        tension: .4, fill: true, pointRadius: 4,
                        pointBackgroundColor: palette.orange,
                    },
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: { legend: { position: 'top' } },
                scales: {
                    x: { grid: { display: false } },
                    y: { grid: { color: '#f0f4f8' }, ticks: { precision: 0 } }
                }
            }
        });
    }

    @if($canViewExecutive && $executive)
    /* ── Décisions par statut ── */
    const decCtx = document.getElementById('decisionStatusChart');
    if (decCtx && window.Chart) {
        new Chart(decCtx, {
            type: 'doughnut',
            data: {
                labels: @json($executive['decision_status_labels']),
                datasets: [{
                    data: @json($executive['decision_status_values']),
                    backgroundColor: [palette.gray, palette.orange, palette.cyan, palette.teal, palette.green, palette.blue, palette.red, palette.purple],
                    borderWidth: 2,
                    borderColor: '#fff',
                    hoverOffset: 6,
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: { position: 'right', labels: { padding: 12, usePointStyle: true } }
                }
            }
        });
    }

    /* ── Validations par statut ── */
    const valCtx = document.getElementById('validationStatusChart');
    if (valCtx && window.Chart) {
        new Chart(valCtx, {
            type: 'bar',
            data: {
                labels: @json($executive['validation_status_labels']),
                datasets: [{
                    label: 'Validations',
                    data: @json($executive['validation_status_values']),
                    backgroundColor: [palette.gray, palette.orange, palette.green, palette.red, palette.blue],
                    borderRadius: 6,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false } },
                    y: { grid: { color: '#f0f4f8' }, ticks: { precision: 0 } }
                }
            }
        });
    }
    @endif

    @if($canViewOperational && $operational)
    /* ── Suivis opérationnels ── */
    if (window.ApexCharts) {
        new ApexCharts(document.querySelector('#operationalStatusChart'), {
            chart: { type: 'bar', height: 220, toolbar: { show: false }, fontFamily: "'Segoe UI', system-ui, sans-serif" },
            series: [{ name: 'Suivis', data: @json($operational['status_values']) }],
            xaxis: { categories: @json($operational['status_labels']), labels: { style: { fontSize: '11px' } } },
            yaxis: { labels: { style: { fontSize: '11px' } } },
            colors: ['#0d6efd'],
            plotOptions: { bar: { borderRadius: 5, columnWidth: '55%' } },
            dataLabels: { enabled: false },
            grid: { borderColor: '#f0f4f8' },
        }).render();
    }
    @endif

    };

    bootCharts();
    window.addEventListener('load', bootCharts, { once: true });
});
</script>
@endpush

