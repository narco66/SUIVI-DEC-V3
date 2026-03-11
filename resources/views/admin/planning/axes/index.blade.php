@extends('layouts.app')
@section('content')
    @include('admin.planning._nav')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Axes strategiques</h1>
        <a class="btn btn-primary" href="{{ route('admin.axes.create') }}">Nouvel axe</a>
    </div>
    <div class="card border-0 shadow-sm"><div class="table-responsive">
        <table class="table mb-0">
            <thead class="table-light"><tr><th>Code</th><th>Titre</th><th>Plan</th><th>Ordre</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($axes as $axis)
                <tr>
                    <td>{{ $axis->code }}</td><td>{{ $axis->title }}</td><td>{{ $axis->actionPlan?->title }}</td><td>{{ $axis->order }}</td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.axes.edit', $axis) }}">Modifier</a>
                        <form method="POST" class="d-inline" action="{{ route('admin.axes.destroy', $axis) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-4 text-secondary">Aucun axe.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div><div class="card-footer bg-white">{{ $axes->links() }}</div></div>
@endsection
