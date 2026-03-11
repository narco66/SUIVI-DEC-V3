@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Suivi operationnel</h1>
        <a class="btn btn-primary" href="{{ route('admin.operational-updates.create') }}">Nouveau suivi</a>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Entite</th>
                    <th>Statut</th>
                    <th>Avancement</th>
                    <th>Validation</th>
                    <th>Rapporteur</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($updates as $update)
                    <tr>
                        <td>{{ $update->report_date?->format('Y-m-d') }}</td>
                        <td>{{ class_basename($update->trackable_type) }} #{{ $update->trackable_id }}</td>
                        <td><span class="badge bg-secondary">{{ $update->status }}</span></td>
                        <td>{{ number_format((float) $update->progress_rate, 2) }}%</td>
                        <td><span class="badge bg-info text-dark">{{ $update->validation_state }}</span></td>
                        <td>{{ $update->reporter?->name }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.operational-updates.edit', $update) }}">Modifier</a>
                            <form method="POST" class="d-inline" action="{{ route('admin.operational-updates.destroy', $update) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-secondary">Aucun suivi operationnel.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $updates->links() }}</div>
    </div>
@endsection
