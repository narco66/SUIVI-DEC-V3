@extends('layouts.app')

@section('content')
    @include('admin.referential._nav')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Organes institutionnels</h1>
        <a href="{{ route('admin.organs.create') }}" class="btn btn-primary">Nouvel organe</a>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light"><tr><th>Nom</th><th>Code</th><th>Niveau</th><th>Parent</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse($organs as $organ)
                    <tr>
                        <td>{{ $organ->name }}</td>
                        <td>{{ $organ->code }}</td>
                        <td>{{ $organ->level }}</td>
                        <td>{{ $organ->parent?->name }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.organs.edit', $organ) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                            <form method="POST" class="d-inline" action="{{ route('admin.organs.destroy', $organ) }}">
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
        <div class="card-footer bg-white">{{ $organs->links() }}</div>
    </div>
@endsection
