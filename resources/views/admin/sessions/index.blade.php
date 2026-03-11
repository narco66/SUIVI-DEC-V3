@extends('layouts.app')
@section('title', 'Sessions institutionnelles')

@section('breadcrumb')
    <li class="breadcrumb-item active">Sessions</li>
@endsection

@section('content')

<div class="d-flex justify-content-between align-items-start mb-3">
    <div class="sd-page-header mb-0">
        <h1><i class="bi bi-calendar-event me-2"></i>Sessions et réunions</h1>
        <p class="sd-page-subtitle">Gestion des sessions statutaires des instances délibérantes de la CEEAC.</p>
    </div>
    @can('session.manage')
        <a class="btn btn-primary btn-action mt-1" href="{{ route('admin.sessions.create') }}">
            <i class="bi bi-plus-lg"></i> Nouvelle session
        </a>
    @endcan
</div>

{{-- Filters --}}
<form method="GET" class="sd-filters mb-3">
    <div style="flex:1;min-width:180px;">
        <input type="text" name="search" class="form-control form-control-sm"
               placeholder="Rechercher code, titre…" value="{{ request('search') }}">
    </div>
    <select name="status" class="form-select form-select-sm" style="max-width:160px;">
        <option value="">Tous les statuts</option>
        @foreach(['draft','scheduled','open','closed','cancelled'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>
                {{ match($s) {
                    'draft'     => 'Brouillon',
                    'scheduled' => 'Planifiée',
                    'open'      => 'En cours',
                    'closed'    => 'Clôturée',
                    'cancelled' => 'Annulée',
                    default     => $s,
                } }}
            </option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-primary btn-sm">
        <i class="bi bi-search me-1"></i>Filtrer
    </button>
    @if(request()->hasAny(['search','status']))
        <a href="{{ route('admin.sessions.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-x-lg"></i>
        </a>
    @endif
</form>

<div class="sd-table-wrap">
    <div class="table-responsive">
        <table class="table sd-table mb-0">
            <thead>
                <tr>
                    <th style="width:110px;">Code</th>
                    <th>Titre / Organe</th>
                    <th style="width:150px;">Période</th>
                    <th style="width:100px;">Lieu</th>
                    <th style="width:120px;">Statut</th>
                    <th class="text-end" style="width:100px;">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($sessions as $session)
                <tr>
                    <td><span class="td-code">{{ $session->code }}</span></td>
                    <td>
                        <div class="fw-600 text-dark">{{ $session->title }}</div>
                        @if($session->organ)
                            <div class="fs-12 text-muted">
                                <i class="bi bi-people me-1"></i>{{ $session->organ->name }}
                            </div>
                        @endif
                    </td>
                    <td class="fs-12">
                        <div class="d-flex align-items-center gap-1">
                            <i class="bi bi-calendar3 text-muted"></i>
                            <span>{{ optional($session->date_start)->format('d/m/Y') }}</span>
                        </div>
                        @if($session->date_end)
                            <div class="d-flex align-items-center gap-1 text-muted">
                                <i class="bi bi-arrow-right" style="font-size:.65rem"></i>
                                <span>{{ optional($session->date_end)->format('d/m/Y') }}</span>
                            </div>
                        @endif
                    </td>
                    <td class="fs-12 text-muted">
                        @if($session->location)
                            <i class="bi bi-geo-alt me-1"></i>{{ \Illuminate\Support\Str::limit($session->location, 24) }}
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        @php $s = $session->status->value ?? $session->status; @endphp
                        <span class="badge-status {{ match($s) {
                            'draft'     => 'badge-draft',
                            'scheduled' => 'badge-pending',
                            'open'      => 'badge-in_progress',
                            'closed'    => 'badge-closed',
                            'cancelled' => 'badge-cancelled',
                            default     => 'badge-draft',
                        } }}">
                            {{ match($s) {
                                'draft'     => 'Brouillon',
                                'scheduled' => 'Planifiée',
                                'open'      => 'En cours',
                                'closed'    => 'Clôturée',
                                'cancelled' => 'Annulée',
                                default     => $s,
                            } }}
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('admin.sessions.edit', $session) }}"
                               class="btn btn-outline-primary btn-action" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @can('session.manage')
                            <form method="POST" action="{{ route('admin.sessions.destroy', $session) }}"
                                  class="d-inline" onsubmit="return confirm('Supprimer cette session ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-action" type="submit" title="Supprimer">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        <div class="sd-empty">
                            <div class="sd-empty-icon"><i class="bi bi-calendar-x"></i></div>
                            <div class="sd-empty-title">Aucune session enregistrée</div>
                            <div class="sd-empty-text">Créez votre première session institutionnelle.</div>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="sd-table-footer d-flex align-items-center justify-content-between flex-wrap gap-2">
        <span class="fs-12 text-muted">{{ $sessions->total() }} session(s) au total</span>
        {{ $sessions->withQueryString()->links() }}
    </div>
</div>

@endsection
