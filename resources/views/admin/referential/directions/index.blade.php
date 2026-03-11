@extends('layouts.app')

@section('content')
    @include('admin.referential._nav')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Directions</h1>
        <a href="{{ route('admin.directions.create') }}" class="btn btn-primary">Nouvelle direction</a>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light"><tr><th>Nom</th><th>Code</th><th>Departement</th><th>Directeur</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse($directions as $direction)
                    <tr>
                        <td>{{ $direction->name }}</td>
                        <td>{{ $direction->code }}</td>
                        <td>{{ $direction->department?->name }}</td>
                        <td>{{ $direction->director?->name }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.directions.edit', $direction) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                            <form method="POST" class="d-inline" action="{{ route('admin.directions.destroy', $direction) }}">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Supprimer ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-4 text-secondary">Aucun enregistrement.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $directions->links() }}</div>
    </div>
@endsection
