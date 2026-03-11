@extends('layouts.app')

@section('title', 'Tableau analytique')

@section('breadcrumb')
    <span class="text-muted">Planification</span>
    <i class="bi bi-chevron-right mx-1 text-muted" style="font-size:.7rem"></i>
    <span>Tableau analytique</span>
@endsection

@section('content')
@include('admin.planning._nav')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h4 mb-0 fw-700">Tableau analytique des activités</h1>
        <p class="text-muted mb-0" style="font-size:.85rem">Vue hiérarchique filtrée avec indicateurs de performance</p>
    </div>
    <a href="{{ route('admin.activities.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nouvelle activité
    </a>
</div>

{{-- ── Filtres avancés ── --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2 px-3">
        <form method="GET" action="{{ route('admin.planning.tableau') }}" id="filterForm">
            <div class="row g-2 align-items-end">
                {{-- Recherche --}}
                <div class="col-md-3">
                    <label class="form-label mb-1 small text-muted">Recherche</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text border-end-0 bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0"
                               placeholder="Titre, code, description..." value="{{ request('search') }}">
                    </div>
                </div>
                {{-- Plan --}}
                <div class="col-md-2">
                    <label class="form-label mb-1 small text-muted">Plan d'action</label>
                    <select name="plan_id" class="form-select form-select-sm" id="planFilter">
                        <option value="">Tous les plans</option>
                        @foreach($plans as $plan)
                            <option value="{{ $plan->id }}" @selected(request('plan_id') == $plan->id)>
                                {{ \Illuminate\Support\Str::limit($plan->title, 30) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                {{-- Axe --}}
                <div class="col-md-2">
                    <label class="form-label mb-1 small text-muted">Axe stratégique</label>
                    <select name="axis_id" class="form-select form-select-sm">
                        <option value="">Tous les axes</option>
                        @foreach($axes as $axis)
                            <option value="{{ $axis->id }}" @selected(request('axis_id') == $axis->id)>
                                {{ $axis->code }} – {{ \Illuminate\Support\Str::limit($axis->title, 25) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                {{-- Action --}}
                <div class="col-md-2">
                    <label class="form-label mb-1 small text-muted">Action</label>
                    <select name="action_id" class="form-select form-select-sm">
                        <option value="">Toutes les actions</option>
                        @foreach($actions as $action)
                            <option value="{{ $action->id }}" @selected(request('action_id') == $action->id)>
                                {{ $action->code }} – {{ \Illuminate\Support\Str::limit($action->title, 25) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                {{-- Statut --}}
                <div class="col-md-1">
                    <label class="form-label mb-1 small text-muted">Statut</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Tous</option>
                        @foreach([
                            'draft'      => 'Brouillon',
                            'active'     => 'Actif',
                            'in_progress'=> 'En cours',
                            'completed'  => 'Achevé',
                            'blocked'    => 'Bloqué',
                            'cancelled'  => 'Annulé',
                        ] as $val => $lbl)
                            <option value="{{ $val }}" @selected(request('status') === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                {{-- Progression --}}
                <div class="col-md-1">
                    <label class="form-label mb-1 small text-muted">Prog. min %</label>
                    <input type="number" name="progress_min" min="0" max="100" class="form-control form-control-sm"
                           placeholder="0" value="{{ request('progress_min') }}">
                </div>
                <div class="col-md-1">
                    <label class="form-label mb-1 small text-muted">Max %</label>
                    <input type="number" name="progress_max" min="0" max="100" class="form-control form-control-sm"
                           placeholder="100" value="{{ request('progress_max') }}">
                </div>
            </div>
            <div class="row g-2 mt-1 align-items-center">
                <div class="col-auto">
                    <div class="form-check form-check-sm">
                        <input class="form-check-input" type="checkbox" name="delayed" id="delayedCheck"
                               value="1" @checked(request()->boolean('delayed'))>
                        <label class="form-check-label small text-danger" for="delayedCheck">
                            <i class="bi bi-exclamation-triangle me-1"></i>En retard uniquement
                        </label>
                    </div>
                </div>
                <div class="col-auto ms-auto d-flex gap-2">
                    <a href="{{ route('admin.planning.tableau') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-x-lg me-1"></i>Réinitialiser
                    </a>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bi bi-funnel me-1"></i>Filtrer
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ── Barre de stats ── --}}
<div class="d-flex flex-wrap gap-3 mb-3 align-items-center" style="font-size:.83rem">
    <span class="text-muted">
        <strong class="text-dark">{{ $stats['total'] }}</strong> activité(s) trouvée(s)
    </span>
    <span class="text-muted">
        Progression moyenne : <strong class="text-dark">{{ $stats['avg_prog'] }}%</strong>
    </span>
    @if(request()->hasAny(['plan_id','axis_id','action_id','status','progress_min','progress_max','delayed','search']))
        <span class="badge bg-primary-subtle text-primary rounded-pill">
            <i class="bi bi-funnel-fill me-1"></i>Filtres actifs
        </span>
    @endif

    {{-- Tri actuel --}}
    <div class="ms-auto d-flex align-items-center gap-1">
        <span class="text-muted small">Trier par :</span>
        @foreach([
            'title'         => 'Titre',
            'end_date'      => 'Échéance',
            'progress_rate' => 'Progression',
            'status'        => 'Statut',
        ] as $col => $label)
            @php
                $active = request('sort', 'end_date') === $col;
                $dir    = $active && request('dir', 'asc') === 'asc' ? 'desc' : 'asc';
            @endphp
            <a href="{{ request()->fullUrlWithQuery(['sort' => $col, 'dir' => $dir, 'page' => 1]) }}"
               class="btn btn-xs btn-outline-secondary {{ $active ? 'active' : '' }}" style="font-size:.75rem;padding:2px 8px">
                {{ $label }}
                @if($active)
                    <i class="bi bi-chevron-{{ request('dir', 'asc') === 'asc' ? 'up' : 'down' }}"></i>
                @endif
            </a>
        @endforeach
    </div>
</div>

{{-- ── Tableau ── --}}
<div class="card border-0 shadow-sm">
    <div class="sd-table-wrap">
        <table class="sd-table">
            <thead>
                <tr>
                    <th style="width:40px">#</th>
                    <th>Activité</th>
                    <th>Plan / Axe / Action</th>
                    <th style="width:100px">Statut</th>
                    <th style="width:130px">Progression</th>
                    <th style="width:100px">Début</th>
                    <th style="width:100px">Échéance</th>
                    <th style="width:70px">Jalons</th>
                    <th style="width:80px">Livrables</th>
                    <th class="text-end" style="width:90px">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activities as $activity)
                    @php
                        $isDelayed = $activity->end_date && $activity->end_date->isPast()
                            && ! in_array($activity->status, ['completed', 'cancelled']);
                    @endphp
                    <tr class="{{ $isDelayed ? 'table-danger bg-opacity-25' : '' }}">
                        <td class="text-muted" style="font-size:.75rem">
                            {{ $activities->firstItem() + $loop->index }}
                        </td>
                        <td>
                            <div class="d-flex align-items-start gap-2">
                                @if($isDelayed)
                                    <i class="bi bi-exclamation-circle-fill text-danger mt-1 flex-shrink-0"
                                       title="En retard"></i>
                                @endif
                                <div>
                                    <div class="fw-500" style="font-size:.88rem">{{ $activity->title }}</div>
                                    @if($activity->code)
                                        <span class="td-code">{{ $activity->code }}</span>
                                    @endif
                                    @if($activity->direction)
                                        <span class="ms-1 badge bg-secondary-subtle text-secondary" style="font-size:.68rem">
                                            <i class="bi bi-building me-1"></i>{{ $activity->direction->name }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="font-size:.75rem;color:#6c757d;line-height:1.5">
                                <div class="text-truncate" style="max-width:200px" title="{{ $activity->action?->axis?->actionPlan?->title }}">
                                    <i class="bi bi-journals me-1"></i>{{ \Illuminate\Support\Str::limit($activity->action?->axis?->actionPlan?->title ?? '—', 28) }}
                                </div>
                                <div class="text-truncate" style="max-width:200px" title="{{ $activity->action?->axis?->title }}">
                                    <i class="bi bi-diagram-3 me-1"></i>{{ \Illuminate\Support\Str::limit($activity->action?->axis?->title ?? '—', 28) }}
                                </div>
                                <div class="text-truncate" style="max-width:200px" title="{{ $activity->action?->title }}">
                                    <i class="bi bi-list-task me-1"></i>{{ \Illuminate\Support\Str::limit($activity->action?->title ?? '—', 28) }}
                                </div>
                            </div>
                        </td>
                        <td>
                            <x-status-badge :status="$activity->status" type="decision" />
                        </td>
                        <td class="td-progress">
                            <div class="d-flex align-items-center gap-1">
                                <div class="progress flex-grow-1" style="height:6px;border-radius:3px">
                                    @php
                                        $pct = $activity->progress_rate ?? 0;
                                        $barClass = $pct >= 80 ? 'bg-success' : ($pct >= 40 ? 'bg-primary' : 'bg-warning');
                                    @endphp
                                    <div class="progress-bar {{ $barClass }}" style="width:{{ $pct }}%"></div>
                                </div>
                                <span style="font-size:.75rem;white-space:nowrap;min-width:30px;text-align:right">
                                    {{ $pct }}%
                                </span>
                            </div>
                        </td>
                        <td style="font-size:.8rem;white-space:nowrap">
                            @if($activity->start_date)
                                <i class="bi bi-calendar3 text-muted me-1"></i>{{ $activity->start_date->format('d/m/Y') }}
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td style="font-size:.8rem;white-space:nowrap">
                            @if($activity->end_date)
                                <i class="bi bi-calendar-x {{ $isDelayed ? 'text-danger' : 'text-muted' }} me-1"></i>
                                <span class="{{ $isDelayed ? 'text-danger fw-600' : '' }}">
                                    {{ $activity->end_date->format('d/m/Y') }}
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @php $ms = $activity->milestones; @endphp
                            @if($ms->count() > 0)
                                @php $achieved = $ms->where('status', 'achieved')->count(); @endphp
                                <span class="badge bg-{{ $achieved === $ms->count() ? 'success' : 'warning' }}-subtle text-{{ $achieved === $ms->count() ? 'success' : 'warning' }}"
                                      title="{{ $achieved }}/{{ $ms->count() }} jalons atteints"
                                      style="font-size:.72rem">
                                    {{ $achieved }}/{{ $ms->count() }}
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @php $dl = $activity->deliverables; @endphp
                            @if($dl->count() > 0)
                                @php $done = $dl->whereIn('status', ['validated', 'completed'])->count(); @endphp
                                <span class="badge bg-{{ $done === $dl->count() ? 'success' : 'primary' }}-subtle text-{{ $done === $dl->count() ? 'success' : 'primary' }}"
                                      title="{{ $done }}/{{ $dl->count() }} livrables validés"
                                      style="font-size:.72rem">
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
                @empty
                    <tr>
                        <td colspan="10">
                            <div class="sd-empty-state py-5">
                                <div class="sd-empty-icon"><i class="bi bi-search"></i></div>
                                <h5>Aucune activité trouvée</h5>
                                <p>Modifiez vos filtres ou créez une nouvelle activité.</p>
                                <a href="{{ route('admin.activities.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-lg me-1"></i>Créer une activité
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($activities->hasPages())
        <div class="card-footer bg-white d-flex justify-content-between align-items-center py-2 px-3">
            <div class="text-muted" style="font-size:.82rem">
                Page {{ $activities->currentPage() }} / {{ $activities->lastPage() }} —
                {{ $activities->total() }} activité(s)
            </div>
            {{ $activities->links() }}
        </div>
    @endif
</div>
@endsection
