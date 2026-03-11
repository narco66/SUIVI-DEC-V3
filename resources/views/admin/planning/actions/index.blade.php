@extends('layouts.app')
@section('content')
    @include('admin.planning._nav')
    <div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h4 mb-0">Actions planifiees</h1><a class="btn btn-primary" href="{{ route('admin.plan-actions.create') }}">Nouvelle action</a></div>
    <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table mb-0">
        <thead class="table-light"><tr><th>Code</th><th>Titre</th><th>Axe</th><th>Priorite</th><th>Statut</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse($actions as $action)
            <tr>
                <td>{{ $action->code }}</td><td>{{ $action->title }}</td><td>{{ $action->axis?->title }}</td><td>{{ $action->priority }}</td><td><span class="badge bg-secondary">{{ $action->status }}</span></td>
                <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.plan-actions.edit', $action) }}">Modifier</a><form method="POST" class="d-inline" action="{{ route('admin.plan-actions.destroy', $action) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button></form></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center py-4 text-secondary">Aucune action.</td></tr>
        @endforelse
        </tbody>
    </table></div><div class="card-footer bg-white">{{ $actions->links() }}</div></div>
@endsection
