@extends('layouts.app')

@section('title', "Plans d'action")

@section('breadcrumb')
    <span class="text-muted">Planification</span>
    <i class="bi bi-chevron-right mx-1 text-muted" style="font-size:.7rem"></i>
    <span>Plans d'action</span>
@endsection

@section('content')
@include('admin.planning._nav')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h4 mb-0 fw-700">Plans d'action</h1>
        <p class="text-muted mb-0" style="font-size:.85rem">Gestion des plans d'action stratégiques</p>
    </div>
    <a href="{{ route('admin.action-plans.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nouveau plan
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="sd-table-wrap">
        <table class="sd-table">
            <thead>
                <tr>
                    <th>Plan d'action</th>
                    <th>Décision</th>
                    <th>Statut</th>
                    <th>Période</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($actionPlans as $plan)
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
                            <x-status-badge :status="$plan->status" type="decision" />
                        </td>
                        <td style="font-size:.82rem;white-space:nowrap;color:#6c757d">
                            @if($plan->start_date || $plan->end_date)
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $plan->start_date?->format('d/m/Y') }} – {{ $plan->end_date?->format('d/m/Y') }}
                            @else
                                <span class="text-muted">Non définie</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.action-plans.show', $plan) }}" class="btn-icon" title="Détail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.planning.gantt', ['plan_id' => $plan->id]) }}" class="btn-icon" title="Gantt">
                                <i class="bi bi-bar-chart-steps"></i>
                            </a>
                            <a href="{{ route('admin.action-plans.edit', $plan) }}" class="btn-icon" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" class="d-inline"
                                  action="{{ route('admin.action-plans.destroy', $plan) }}"
                                  onsubmit="return confirm('Supprimer ce plan d\'action ?')">
                                @csrf @method('DELETE')
                                <button class="btn-icon text-danger" type="submit" title="Supprimer">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="sd-empty-state py-5">
                                <div class="sd-empty-icon"><i class="bi bi-journals"></i></div>
                                <h5>Aucun plan d'action</h5>
                                <p>Créez un plan d'action pour commencer la planification stratégique.</p>
                                <a href="{{ route('admin.action-plans.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-lg me-1"></i>Créer un plan d'action
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($actionPlans->hasPages())
        <div class="card-footer bg-white">{{ $actionPlans->links() }}</div>
    @endif
</div>
@endsection
