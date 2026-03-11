@extends('layouts.app')
@section('title', 'Décisions communautaires')

@section('breadcrumb')
    <li class="breadcrumb-item active">Décisions</li>
@endsection

@section('content')

{{-- ── Page header ──────────────────────────────────────────── --}}
<div class="d-flex justify-content-between align-items-start mb-3">
    <div class="sd-page-header mb-0">
        <h1><i class="bi bi-file-earmark-text me-2"></i>Décisions communautaires</h1>
        <p class="sd-page-subtitle">Cycle de vie des décisions issues des sessions institutionnelles CEEAC.</p>
    </div>
    @can('decision.manage')
        <a href="{{ route('admin.decisions.create') }}" class="btn btn-primary btn-action mt-1">
            <i class="bi bi-plus-lg"></i> Nouvelle décision
        </a>
    @endcan
</div>

{{-- ── Filters ───────────────────────────────────────────────── --}}
<form method="GET" class="sd-filters mb-3">
    <div style="flex:1;min-width:200px;">
        <input type="text" name="search" class="form-control form-control-sm"
               placeholder="&#xF52A; Rechercher code, titre…" value="{{ request('search') }}"
               style="padding-left:.85rem;">
    </div>
    <select name="status" class="form-select form-select-sm" style="max-width:160px;">
        <option value="">Tous les statuts</option>
        @foreach(['draft','active','in_progress','validated','closed','cancelled'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>
                {{ match($s) {
                    'draft'       => 'Brouillon',
                    'active'      => 'Active',
                    'in_progress' => 'En cours',
                    'validated'   => 'Validée',
                    'closed'      => 'Clôturée',
                    'cancelled'   => 'Annulée',
                    default       => $s,
                } }}
            </option>
        @endforeach
    </select>
    <select name="priority" class="form-select form-select-sm" style="max-width:140px;">
        <option value="">Toutes priorités</option>
        <option value="1" @selected(request('priority') == '1')>🔴 Critique</option>
        <option value="2" @selected(request('priority') == '2')>🟠 Haute</option>
        <option value="3" @selected(request('priority') == '3')>🔵 Normale</option>
        <option value="4" @selected(request('priority') == '4')>⚪ Basse</option>
    </select>
    <button type="submit" class="btn btn-primary btn-sm">
        <i class="bi bi-search me-1"></i>Filtrer
    </button>
    @if(request()->hasAny(['search','status','priority']))
        <a href="{{ route('admin.decisions.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-x-lg"></i> Réinitialiser
        </a>
    @endif
</form>

{{-- ── Table ─────────────────────────────────────────────────── --}}
<div class="sd-table-wrap">
    <div class="table-responsive">
        <table class="table sd-table mb-0">
            <thead>
                <tr>
                    <th style="width:120px;">Code</th>
                    <th>Titre</th>
                    <th>Session</th>
                    <th>Type</th>
                    <th style="width:90px;">Priorité</th>
                    <th style="width:130px;">Statut</th>
                    <th style="width:110px;">Avancement</th>
                    <th class="text-end" style="width:110px;">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($decisions as $decision)
                <tr>
                    <td><span class="td-code">{{ $decision->code }}</span></td>
                    <td>
                        <span class="fw-600 text-dark">{{ \Illuminate\Support\Str::limit($decision->title, 72) }}</span>
                        @if($decision->date_echeance && $decision->date_echeance->isPast() && !in_array($decision->status->value, ['closed','cancelled']))
                            <span class="ms-1 badge-status badge-delayed"><i class="bi bi-clock-history"></i> En retard</span>
                        @endif
                    </td>
                    <td class="text-muted fs-12">{{ $decision->session?->code }}</td>
                    <td class="text-muted fs-12">{{ $decision->type?->name }}</td>
                    <td>
                        @php $prio = $decision->priority; @endphp
                        <span class="badge-prio badge-prio-{{ $prio }}">
                            {{ match($prio) { 1=>'Critique', 2=>'Haute', 3=>'Normale', 4=>'Basse', default=>$prio } }}
                        </span>
                    </td>
                    <td>
                        @php $s = $decision->status->value; @endphp
                        <span class="badge-status badge-{{ $s }}">
                            {{ match($s) {
                                'draft'       => 'Brouillon',
                                'active'      => 'Active',
                                'in_progress' => 'En cours',
                                'validated'   => 'Validée',
                                'closed'      => 'Clôturée',
                                'cancelled'   => 'Annulée',
                                default       => $s,
                            } }}
                        </span>
                    </td>
                    <td class="td-progress">
                        <div class="d-flex align-items-center gap-1">
                            <div class="progress flex-grow-1" style="height:6px;">
                                <div class="progress-bar {{ $decision->progress_rate >= 75 ? 'bg-success' : ($decision->progress_rate >= 40 ? 'bg-primary' : 'bg-warning') }}"
                                     style="width:{{ $decision->progress_rate }}%"></div>
                            </div>
                            <span class="fs-12 text-muted fw-600" style="min-width:30px;">{{ $decision->progress_rate }}%</span>
                        </div>
                    </td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('admin.decisions.edit', $decision) }}"
                               class="btn btn-outline-primary btn-action" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @can('decision.manage')
                            <form method="POST" action="{{ route('admin.decisions.destroy', $decision) }}"
                                  onsubmit="return confirm('Confirmer la suppression de cette décision ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-action" title="Supprimer">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">
                        <div class="sd-empty">
                            <div class="sd-empty-icon"><i class="bi bi-file-earmark-x"></i></div>
                            <div class="sd-empty-title">Aucune décision trouvée</div>
                            <div class="sd-empty-text">Aucune décision ne correspond aux critères sélectionnés.</div>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="sd-table-footer d-flex align-items-center justify-content-between flex-wrap gap-2">
        <span class="fs-12 text-muted">
            {{ $decisions->total() }} décision(s) au total
        </span>
        {{ $decisions->withQueryString()->links() }}
    </div>
</div>

@endsection
