@extends('layouts.app')

@section('title', $actionPlan->title)

@section('breadcrumb')
    <a href="{{ route('admin.action-plans.index') }}" class="text-muted text-decoration-none">Plans d'action</a>
    <i class="bi bi-chevron-right mx-1 text-muted" style="font-size:.7rem"></i>
    <span>{{ \Illuminate\Support\Str::limit($actionPlan->title, 40) }}</span>
@endsection

@section('content')
@include('admin.planning._nav')

{{-- ── En-tête du plan ── --}}
<div class="card border-0 shadow-sm mb-4" style="border-left:4px solid var(--sd-primary) !important">
    <div class="card-body">
        <div class="row g-3 align-items-start">
            <div class="col-md-7">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <h1 class="h4 mb-0 fw-700">{{ $actionPlan->title }}</h1>
                    <x-status-badge :status="$actionPlan->status" type="decision" />
                </div>
                @if($actionPlan->decision)
                    <div class="text-muted mb-2" style="font-size:.85rem">
                        <i class="bi bi-link-45deg me-1"></i>
                        Décision liée :
                        <a href="{{ route('admin.decisions.edit', $actionPlan->decision) }}"
                           class="text-decoration-none fw-500">
                            {{ $actionPlan->decision->code }} — {{ $actionPlan->decision->title }}
                        </a>
                    </div>
                @endif
                @if($actionPlan->description)
                    <p class="text-muted mb-0" style="font-size:.85rem">{{ $actionPlan->description }}</p>
                @endif
            </div>
            <div class="col-md-5">
                <div class="row g-2">
                    <div class="col-6">
                        <div style="font-size:.75rem;color:#6c757d">Période</div>
                        <div style="font-size:.88rem">
                            <i class="bi bi-calendar3 me-1 text-muted"></i>
                            @if($actionPlan->start_date || $actionPlan->end_date)
                                {{ $actionPlan->start_date?->format('d/m/Y') }} – {{ $actionPlan->end_date?->format('d/m/Y') }}
                            @else
                                <span class="text-muted">Non définie</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="font-size:.75rem;color:#6c757d">Progression globale</div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height:8px;border-radius:4px">
                                <div class="progress-bar" style="width:{{ $kpis['progress'] }}%;background:var(--sd-primary)"></div>
                            </div>
                            <span class="fw-600" style="font-size:.88rem;min-width:35px">{{ $kpis['progress'] }}%</span>
                        </div>
                    </div>
                </div>
                {{-- KPI mini-badges --}}
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <span class="badge bg-primary-subtle text-primary rounded-pill" title="Axes">
                        <i class="bi bi-diagram-3 me-1"></i>{{ $kpis['axes'] }} axes
                    </span>
                    <span class="badge bg-info-subtle text-info rounded-pill" title="Actions">
                        <i class="bi bi-list-task me-1"></i>{{ $kpis['actions'] }} actions
                    </span>
                    <span class="badge bg-orange-subtle text-warning rounded-pill" title="Activités">
                        <i class="bi bi-activity me-1"></i>{{ $kpis['activities'] }} activités
                    </span>
                    <span class="badge bg-success-subtle text-success rounded-pill" title="Jalons">
                        <i class="bi bi-flag me-1"></i>{{ $kpis['milestones'] }} jalons
                    </span>
                    <span class="badge bg-secondary-subtle text-secondary rounded-pill" title="Livrables">
                        <i class="bi bi-file-earmark-check me-1"></i>{{ $kpis['deliverables'] }} livrables
                    </span>
                    @if($kpis['delayed'] > 0)
                        <span class="badge bg-danger-subtle text-danger rounded-pill">
                            <i class="bi bi-exclamation-triangle me-1"></i>{{ $kpis['delayed'] }} en retard
                        </span>
                    @endif
                    @if($kpis['completed'] > 0)
                        <span class="badge bg-success-subtle text-success rounded-pill">
                            <i class="bi bi-check-circle me-1"></i>{{ $kpis['completed'] }} achevées
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer bg-white border-top-0 d-flex gap-2 py-2">
        <a href="{{ route('admin.planning.gantt', ['plan_id' => $actionPlan->id]) }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-bar-chart-steps me-1"></i>Voir en Gantt
        </a>
        <a href="{{ route('admin.action-plans.edit', $actionPlan) }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-pencil me-1"></i>Modifier
        </a>
        <a href="{{ route('admin.axes.create') }}" class="btn btn-sm btn-primary ms-auto">
            <i class="bi bi-plus-lg me-1"></i>Ajouter un axe
        </a>
    </div>
</div>

{{-- ── Hiérarchie des axes ── --}}
@forelse($actionPlan->axes as $axis)
    <div class="card border-0 shadow-sm mb-3">
        {{-- En-tête axe --}}
        <div class="card-header d-flex align-items-center justify-content-between py-2 px-3"
             style="background:linear-gradient(90deg,var(--sd-primary) 0,#2a4f8f 100%);border-radius:var(--bs-card-border-radius) var(--bs-card-border-radius) 0 0">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm text-white p-0 border-0"
                        data-bs-toggle="collapse"
                        data-bs-target="#axis-{{ $axis->id }}">
                    <i class="bi bi-chevron-down"></i>
                </button>
                @if($axis->code)
                    <span class="badge bg-white text-primary fw-600" style="font-size:.72rem">{{ $axis->code }}</span>
                @endif
                <h6 class="mb-0 text-white fw-600">{{ $axis->title }}</h6>
            </div>
            <div class="d-flex align-items-center gap-3">
                @php
                    $axisActivities = $axis->actions->flatMap(fn($a) => $a->activities);
                    $axisProgress   = round($axisActivities->avg('progress_rate') ?? 0, 1);
                @endphp
                <div class="d-flex align-items-center gap-2 text-white-50" style="font-size:.8rem">
                    <span>{{ $axis->actions->count() }} actions</span>
                    <span>·</span>
                    <span>{{ $axisActivities->count() }} activités</span>
                    <span>·</span>
                    <span class="text-white fw-600">{{ $axisProgress }}%</span>
                </div>
                <a href="{{ route('admin.axes.edit', $axis) }}" class="text-white-50 text-decoration-none" title="Modifier l'axe">
                    <i class="bi bi-pencil-square" style="font-size:.85rem"></i>
                </a>
            </div>
        </div>

        {{-- Corps axe (collapsible) --}}
        <div class="collapse show" id="axis-{{ $axis->id }}">
            @forelse($axis->actions as $action)
                <div class="border-bottom" style="margin:0">
                    {{-- En-tête action --}}
                    <div class="d-flex align-items-center justify-content-between px-3 py-2"
                         style="background:#f8f9fa;border-left:3px solid var(--sd-gold)">
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-sm text-secondary p-0 border-0"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#action-{{ $action->id }}">
                                <i class="bi bi-chevron-down" style="font-size:.8rem"></i>
                            </button>
                            @if($action->code)
                                <span class="td-code">{{ $action->code }}</span>
                            @endif
                            <span class="fw-500" style="font-size:.88rem">{{ $action->title }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-3" style="font-size:.8rem;color:#6c757d">
                            @php
                                $actionProgress = round($action->activities->avg('progress_rate') ?? 0, 1);
                            @endphp
                            <span>{{ $action->activities->count() }} activités</span>
                            <div class="d-flex align-items-center gap-1">
                                <div class="progress" style="width:60px;height:5px;border-radius:3px">
                                    <div class="progress-bar bg-warning" style="width:{{ $actionProgress }}%"></div>
                                </div>
                                <span class="fw-600 text-dark">{{ $actionProgress }}%</span>
                            </div>
                            <a href="{{ route('admin.plan-actions.edit', $action) }}" class="text-muted text-decoration-none" title="Modifier l'action">
                                <i class="bi bi-pencil-square" style="font-size:.8rem"></i>
                            </a>
                        </div>
                    </div>

                    {{-- Activités de l'action --}}
                    <div class="collapse show" id="action-{{ $action->id }}">
                        @if($action->activities->count())
                            <div class="sd-table-wrap" style="margin:0">
                                <table class="sd-table" style="font-size:.82rem">
                                    <thead>
                                        <tr>
                                            <th class="ps-4">Activité</th>
                                            <th>Direction</th>
                                            <th>Statut</th>
                                            <th style="width:130px">Progression</th>
                                            <th style="width:90px">Début</th>
                                            <th style="width:90px">Échéance</th>
                                            <th style="width:70px">Jalons</th>
                                            <th style="width:80px">Livrables</th>
                                            <th class="text-end" style="width:80px">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($action->activities as $activity)
                                            @php
                                                $delayed = $activity->end_date && $activity->end_date->isPast()
                                                    && ! in_array($activity->status, ['completed', 'cancelled']);
                                            @endphp
                                            <tr class="{{ $delayed ? 'table-danger bg-opacity-25' : '' }}">
                                                <td class="ps-4">
                                                    <div class="d-flex align-items-start gap-1">
                                                        @if($delayed)
                                                            <i class="bi bi-exclamation-circle-fill text-danger mt-1 flex-shrink-0" title="En retard"></i>
                                                        @endif
                                                        <div>
                                                            <div class="fw-500">{{ $activity->title }}</div>
                                                            @if($activity->code)
                                                                <span class="td-code">{{ $activity->code }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-muted">{{ $activity->direction?->name ?? '—' }}</td>
                                                <td>
                                                    <x-status-badge :status="$activity->status" type="decision" />
                                                </td>
                                                <td class="td-progress">
                                                    @php $pct = $activity->progress_rate ?? 0; @endphp
                                                    <div class="d-flex align-items-center gap-1">
                                                        <div class="progress flex-grow-1" style="height:5px;border-radius:3px">
                                                            <div class="progress-bar {{ $pct >= 80 ? 'bg-success' : ($pct >= 40 ? 'bg-primary' : 'bg-warning') }}"
                                                                 style="width:{{ $pct }}%"></div>
                                                        </div>
                                                        <span style="min-width:28px;text-align:right">{{ $pct }}%</span>
                                                    </div>
                                                </td>
                                                <td class="text-muted" style="white-space:nowrap">
                                                    {{ $activity->start_date?->format('d/m/Y') ?? '—' }}
                                                </td>
                                                <td style="white-space:nowrap">
                                                    <span class="{{ $delayed ? 'text-danger fw-600' : 'text-muted' }}">
                                                        {{ $activity->end_date?->format('d/m/Y') ?? '—' }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    @php $ms = $activity->milestones; @endphp
                                                    @if($ms->count())
                                                        @php $ach = $ms->where('status', 'achieved')->count(); @endphp
                                                        <span class="badge bg-{{ $ach === $ms->count() ? 'success' : 'warning' }}-subtle text-{{ $ach === $ms->count() ? 'success' : 'warning' }}"
                                                              title="{{ $ach }}/{{ $ms->count() }} atteints" style="font-size:.7rem">
                                                            {{ $ach }}/{{ $ms->count() }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">—</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @php $dl = $activity->deliverables; @endphp
                                                    @if($dl->count())
                                                        @php $done = $dl->whereIn('status', ['validated','completed'])->count(); @endphp
                                                        <span class="badge bg-{{ $done === $dl->count() ? 'success' : 'primary' }}-subtle text-{{ $done === $dl->count() ? 'success' : 'primary' }}"
                                                              title="{{ $done }}/{{ $dl->count() }} validés" style="font-size:.7rem">
                                                            {{ $done }}/{{ $dl->count() }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">—</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    <a href="{{ route('admin.activities.edit', $activity) }}" class="btn-icon" title="Modifier">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form method="POST" class="d-inline"
                                                          action="{{ route('admin.activities.destroy', $activity) }}"
                                                          onsubmit="return confirm('Supprimer cette activité ?')">
                                                        @csrf @method('DELETE')
                                                        <button class="btn-icon text-danger" type="submit" title="Supprimer">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-3 text-muted ps-4" style="font-size:.83rem">
                                <i class="bi bi-activity me-1"></i>
                                Aucune activité pour cette action.
                                <a href="{{ route('admin.activities.create') }}" class="ms-1">Créer</a>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-3 text-muted" style="font-size:.83rem">
                    <i class="bi bi-list-task me-1"></i>
                    Aucune action pour cet axe.
                    <a href="{{ route('admin.plan-actions.create') }}" class="ms-1">Créer une action</a>
                </div>
            @endforelse
        </div>
    </div>
@empty
    <div class="sd-empty-state">
        <div class="sd-empty-icon"><i class="bi bi-diagram-3"></i></div>
        <h5>Aucun axe stratégique</h5>
        <p>Commencez par définir les axes stratégiques de ce plan d'action.</p>
        <a href="{{ route('admin.axes.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Ajouter un axe
        </a>
    </div>
@endforelse
@endsection
