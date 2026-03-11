@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Validations</h1>
        @can('validation.manage')
            <a class="btn btn-primary" href="{{ route('admin.validations.create') }}">Nouvelle demande</a>
        @endcan
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-secondary small">Total</div>
                    <div class="h4 mb-0">{{ $kpis['total'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-secondary small">Soumises</div>
                    <div class="h4 mb-0 text-warning">{{ $kpis['submitted'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-secondary small">En attente de mon approbation</div>
                    <div class="h4 mb-0 text-primary">{{ $kpis['my_pending'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2 mb-3">
                <a
                    href="{{ route('admin.validations.index', array_merge(request()->except('page'), ['preset' => 'submitted'])) }}"
                    class="btn btn-sm {{ ($filters['preset'] ?? null) === 'submitted' ? 'btn-primary' : 'btn-outline-primary' }}"
                >
                    Soumises
                </a>
                <a
                    href="{{ route('admin.validations.index', array_merge(request()->except('page'), ['preset' => 'my-pending'])) }}"
                    class="btn btn-sm {{ ($filters['preset'] ?? null) === 'my-pending' ? 'btn-warning' : 'btn-outline-warning' }}"
                >
                    En attente de mon approbation
                </a>
            </div>

            <form method="GET" action="{{ route('admin.validations.index') }}" class="row g-2">
                <div class="col-12 col-md-4">
                    <label class="form-label mb-1" for="q">Recherche</label>
                    <input
                        id="q"
                        name="q"
                        type="text"
                        class="form-control"
                        value="{{ $filters['q'] ?? '' }}"
                        placeholder="ID, demandeur, justification..."
                    >
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label mb-1" for="status">Statut</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Tous</option>
                        @foreach($statusOptions as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label mb-1" for="workflow_id">Circuit</label>
                    <select id="workflow_id" name="workflow_id" class="form-select">
                        <option value="">Tous</option>
                        @foreach($workflows as $workflow)
                            <option value="{{ $workflow->id }}" @selected((string) ($filters['workflow_id'] ?? '') === (string) $workflow->id)>
                                {{ $workflow->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label mb-1" for="requested_by">Demandeur</label>
                    <select id="requested_by" name="requested_by" class="form-select">
                        <option value="">Tous</option>
                        @foreach($requesters as $requester)
                            <option value="{{ $requester->id }}" @selected((string) ($filters['requested_by'] ?? '') === (string) $requester->id)>
                                {{ $requester->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label mb-1" for="target_type">Type de cible</label>
                    <select id="target_type" name="target_type" class="form-select">
                        <option value="">Tous</option>
                        @foreach($targetTypeOptions as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['target_type'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label mb-1" for="date_from">Du</label>
                    <input id="date_from" name="date_from" type="date" class="form-control" value="{{ $filters['date_from'] ?? '' }}">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label mb-1" for="date_to">Au</label>
                    <input id="date_to" name="date_to" type="date" class="form-control" value="{{ $filters['date_to'] ?? '' }}">
                </div>
                <div class="col-12 col-md-5 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">Filtrer</button>
                    <a href="{{ route('admin.validations.index') }}" class="btn btn-outline-secondary">Reinitialiser</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Cible</th>
                    <th>Circuit</th>
                    <th>Statut</th>
                    <th>Niveau</th>
                    <th>Demandeur</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($validations as $item)
                    @php
                        $statusClass = match ($item->status) {
                            'draft' => 'bg-secondary',
                            'submitted' => 'bg-warning text-dark',
                            'approved' => 'bg-success',
                            'rejected' => 'bg-danger',
                            default => 'bg-secondary',
                        };
                        $statusLabel = match ($item->status) {
                            'draft' => 'Brouillon',
                            'submitted' => 'Soumise',
                            'approved' => 'Approuvee',
                            'rejected' => 'Rejetee',
                            default => $item->status,
                        };
                    @endphp
                    <tr>
                        <td>#{{ $item->id }}</td>
                        <td>{{ class_basename($item->validatable_type) }} #{{ $item->validatable_id }}</td>
                        <td>{{ $item->workflow?->name }}</td>
                        <td><span class="badge {{ $statusClass }}">{{ $statusLabel }}</span></td>
                        <td>{{ $item->current_level ?? '-' }}</td>
                        <td>{{ $item->requester?->name }}</td>
                        <td class="text-end">
                            @can('validation.manage')
                                @if($item->status === 'draft')
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.validations.edit', $item) }}">Modifier</a>
                                    <form method="POST" class="d-inline" action="{{ route('admin.validations.submit', $item) }}">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-success" type="submit">Soumettre</button>
                                    </form>
                                @endif
                            @endcan

                            @can('validation.approve')
                                @if($item->status === 'submitted')
                                    <form method="POST" class="d-inline" action="{{ route('admin.validations.approve', $item) }}">
                                        @csrf
                                        <button class="btn btn-sm btn-success" type="submit">Approuver</button>
                                    </form>
                                    <form method="POST" class="d-inline" action="{{ route('admin.validations.reject', $item) }}">
                                        @csrf
                                        <button class="btn btn-sm btn-danger" type="submit">Rejeter</button>
                                    </form>
                                @endif
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-secondary">Aucune demande de validation.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $validations->links() }}</div>
    </div>
@endsection
