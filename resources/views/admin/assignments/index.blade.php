@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 mb-0">Affectations</h1>
            <p class="text-secondary small mb-0">Attribution des responsabilites sur sessions, decisions, actions et activites.</p>
        </div>
        <a href="{{ route('admin.assignments.create') }}" class="btn btn-primary">Nouvelle affectation</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                <tr>
                    <th>Type</th>
                    <th>Acteur</th>
                    <th>Entite</th>
                    <th>Institution/Pays</th>
                    <th>Periode</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($assignments as $assignment)
                    <tr>
                        <td><span class="badge bg-secondary">{{ $assignment->type }}</span></td>
                        <td>{{ $assignment->user?->name }}</td>
                        <td>{{ class_basename($assignment->assignable_type) }} #{{ $assignment->assignable_id }}</td>
                        <td>{{ $assignment->institution?->name ?? '-' }} / {{ $assignment->country?->name ?? '-' }}</td>
                        <td>{{ optional($assignment->start_date)->format('d/m/Y') }} - {{ optional($assignment->end_date)->format('d/m/Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.assignments.edit', $assignment) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                            <form method="POST" class="d-inline" action="{{ route('admin.assignments.destroy', $assignment) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cette affectation ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-secondary">Aucune affectation.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $assignments->links() }}</div>
    </div>
@endsection
