@extends('layouts.app')
@section('content')
    @include('admin.planning._nav')
    <div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h4 mb-0">Livrables</h1><a class="btn btn-primary" href="{{ route('admin.deliverables.create') }}">Nouveau livrable</a></div>
    <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table mb-0">
        <thead class="table-light"><tr><th>Titre</th><th>Activite</th><th>Echeance</th><th>Statut</th><th class="text-end">Actions</th></tr></thead>
        <tbody>@forelse($deliverables as $deliverable)<tr><td>{{ $deliverable->title }}</td><td>{{ $deliverable->activity?->title }}</td><td>{{ optional($deliverable->expected_date)->format('d/m/Y') }}</td><td><span class="badge bg-secondary">{{ $deliverable->status }}</span></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.deliverables.edit', $deliverable) }}">Modifier</a><form method="POST" class="d-inline" action="{{ route('admin.deliverables.destroy', $deliverable) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button></form></td></tr>@empty<tr><td colspan="5" class="text-center py-4 text-secondary">Aucun livrable.</td></tr>@endforelse</tbody>
    </table></div><div class="card-footer bg-white">{{ $deliverables->links() }}</div></div>
@endsection
