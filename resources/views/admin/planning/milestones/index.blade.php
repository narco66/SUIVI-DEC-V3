@extends('layouts.app')
@section('content')
    @include('admin.planning._nav')
    <div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h4 mb-0">Jalons</h1><a class="btn btn-primary" href="{{ route('admin.milestones.create') }}">Nouveau jalon</a></div>
    <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table mb-0">
        <thead class="table-light"><tr><th>Titre</th><th>Activite</th><th>Echeance</th><th>Statut</th><th class="text-end">Actions</th></tr></thead>
        <tbody>@forelse($milestones as $milestone)<tr><td>{{ $milestone->title }}</td><td>{{ $milestone->activity?->title }}</td><td>{{ optional($milestone->expected_date)->format('d/m/Y') }}</td><td><span class="badge bg-secondary">{{ $milestone->status }}</span></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.milestones.edit', $milestone) }}">Modifier</a><form method="POST" class="d-inline" action="{{ route('admin.milestones.destroy', $milestone) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button></form></td></tr>@empty<tr><td colspan="5" class="text-center py-4 text-secondary">Aucun jalon.</td></tr>@endforelse</tbody>
    </table></div><div class="card-footer bg-white">{{ $milestones->links() }}</div></div>
@endsection
