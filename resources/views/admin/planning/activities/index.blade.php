@extends('layouts.app')
@section('content')
    @include('admin.planning._nav')
    <div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h4 mb-0">Activites</h1><a class="btn btn-primary" href="{{ route('admin.activities.create') }}">Nouvelle activite</a></div>
    <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table mb-0">
        <thead class="table-light"><tr><th>Code</th><th>Titre</th><th>Action</th><th>Direction</th><th>Statut</th><th class="text-end">Actions</th></tr></thead>
        <tbody>@forelse($activities as $activity)<tr><td>{{ $activity->code }}</td><td>{{ $activity->title }}</td><td>{{ $activity->action?->title }}</td><td>{{ $activity->direction?->name }}</td><td><span class="badge bg-secondary">{{ $activity->status }}</span></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.activities.edit', $activity) }}">Modifier</a><form method="POST" class="d-inline" action="{{ route('admin.activities.destroy', $activity) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button></form></td></tr>@empty<tr><td colspan="6" class="text-center py-4 text-secondary">Aucune activite.</td></tr>@endforelse</tbody>
    </table></div><div class="card-footer bg-white">{{ $activities->links() }}</div></div>
@endsection
