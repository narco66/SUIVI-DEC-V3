@extends('layouts.app')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h4 mb-1">Rapports institutionnels</h1>
            <p class="text-secondary mb-0">Pilotage stratégique, suivi opérationnel et reddition de comptes.</p>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-danger btn-sm"
               href="{{ route('admin.reports.export', ['report' => $payload['key'], 'format' => 'pdf'] + request()->query()) }}">
                Exporter en PDF
            </a>
            <a class="btn btn-outline-success btn-sm"
               href="{{ route('admin.reports.export', ['report' => $payload['key'], 'format' => 'excel'] + request()->query()) }}">
                Exporter en Excel
            </a>
            <a class="btn btn-outline-primary btn-sm"
               href="{{ route('admin.reports.export', ['report' => $payload['key'], 'format' => 'csv'] + request()->query()) }}">
                Exporter en CSV
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body pb-2">
            <div class="d-flex flex-wrap gap-2 mb-3">
                @foreach($catalog as $key => $label)
                    <a class="btn btn-sm {{ $filters['report'] === $key ? 'btn-primary' : 'btn-outline-secondary' }}"
                       href="{{ route('admin.reports.index', array_merge(request()->query(), ['report' => $key])) }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form method="GET" class="row g-3">
                <input type="hidden" name="report" value="{{ $filters['report'] }}">

                <div class="col-md-3">
                    <label class="form-label" for="from">Date debut</label>
                    <input id="from" class="form-control" type="date" name="from" value="{{ $filters['from'] }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="to">Date fin</label>
                    <input id="to" class="form-control" type="date" name="to" value="{{ $filters['to'] }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="plan_id">Plan</label>
                    <select id="plan_id" class="form-select" name="plan_id">
                        <option value="">Tous</option>
                        @foreach($filterOptions['plans'] as $plan)
                            <option value="{{ $plan->id }}" @selected((int) $filters['plan_id'] === $plan->id)>{{ $plan->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="axis_id">Axe</label>
                    <select id="axis_id" class="form-select" name="axis_id">
                        <option value="">Tous</option>
                        @foreach($filterOptions['axes'] as $axis)
                            <option value="{{ $axis->id }}" @selected((int) $filters['axis_id'] === $axis->id)>{{ $axis->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="action_id">Action</label>
                    <select id="action_id" class="form-select" name="action_id">
                        <option value="">Toutes</option>
                        @foreach($filterOptions['actions'] as $action)
                            <option value="{{ $action->id }}" @selected((int) $filters['action_id'] === $action->id)>{{ $action->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="activity_id">Activite</label>
                    <select id="activity_id" class="form-select" name="activity_id">
                        <option value="">Toutes</option>
                        @foreach($filterOptions['activities'] as $activity)
                            <option value="{{ $activity->id }}" @selected((int) $filters['activity_id'] === $activity->id)>{{ $activity->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="deliverable_id">Livrable</label>
                    <select id="deliverable_id" class="form-select" name="deliverable_id">
                        <option value="">Tous</option>
                        @foreach($filterOptions['deliverables'] as $deliverable)
                            <option value="{{ $deliverable->id }}" @selected((int) $filters['deliverable_id'] === $deliverable->id)>{{ $deliverable->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="responsible_id">Responsable</label>
                    <select id="responsible_id" class="form-select" name="responsible_id">
                        <option value="">Tous</option>
                        @foreach($filterOptions['responsibles'] as $user)
                            <option value="{{ $user->id }}" @selected((int) $filters['responsible_id'] === $user->id)>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="institution_id">Structure</label>
                    <select id="institution_id" class="form-select" name="institution_id">
                        <option value="">Toutes</option>
                        @foreach($filterOptions['institutions'] as $institution)
                            <option value="{{ $institution->id }}" @selected((int) $filters['institution_id'] === $institution->id)>{{ $institution->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="direction_id">Direction</label>
                    <select id="direction_id" class="form-select" name="direction_id">
                        <option value="">Toutes</option>
                        @foreach($filterOptions['directions'] as $direction)
                            <option value="{{ $direction->id }}" @selected((int) $filters['direction_id'] === $direction->id)>{{ $direction->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="status">Statut</label>
                    <input id="status" class="form-control" type="text" name="status" value="{{ $filters['status'] }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="validation_state">Validation</label>
                    <select id="validation_state" class="form-select" name="validation_state">
                        <option value="">Tous</option>
                        @foreach(['draft' => 'Brouillon', 'submitted' => 'Soumis', 'approved' => 'Approuve', 'rejected' => 'Rejete'] as $value => $label)
                            <option value="{{ $value }}" @selected($filters['validation_state'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="criticality">Criticite</label>
                    <select id="criticality" class="form-select" name="criticality">
                        <option value="">Toutes</option>
                        @foreach(['low' => 'Faible', 'medium' => 'Moyenne', 'high' => 'Elevee'] as $value => $label)
                            <option value="{{ $value }}" @selected($filters['criticality'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="audit_action">Action audit</label>
                    <select id="audit_action" class="form-select" name="audit_action">
                        <option value="">Toutes</option>
                        @foreach($filterOptions['audit_actions'] as $auditAction)
                            <option value="{{ $auditAction }}" @selected($filters['audit_action'] === $auditAction)>{{ $auditAction }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="q">Recherche</label>
                    <input id="q" class="form-control" type="text" name="q" value="{{ $filters['q'] }}" placeholder="URL, requete, IP...">
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="progress_min">Avancement min (%)</label>
                    <input id="progress_min" class="form-control" type="number" step="0.01" name="progress_min" value="{{ $filters['progress_min'] }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="progress_max">Avancement max (%)</label>
                    <input id="progress_max" class="form-control" type="number" step="0.01" name="progress_max" value="{{ $filters['progress_max'] }}">
                </div>
                <div class="col-md-2 align-self-end">
                    <button class="btn btn-primary w-100" type="submit">Appliquer</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-3">
        @foreach($payload['kpis'] as $kpi)
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="small text-secondary">{{ $kpi['label'] }}</div>
                        <div class="display-6">{{ $kpi['value'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <strong>{{ $payload['title'] }}</strong>
            <small class="text-secondary">
                Periode: {{ $payload['period']['from'] }} au {{ $payload['period']['to'] }} |
                Lignes: {{ count($payload['rows']) }}
            </small>
        </div>
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-light">
                <tr>
                    @foreach($payload['columns'] as $label)
                        <th>{{ $label }}</th>
                    @endforeach
                </tr>
                </thead>
                <tbody>
                @forelse($payload['rows'] as $row)
                    <tr>
                        @foreach(array_keys($payload['columns']) as $key)
                            <td>{{ $row[$key] ?? '-' }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($payload['columns']) }}" class="text-center py-4 text-secondary">
                            Aucune donnee disponible pour les criteres selectionnes.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
