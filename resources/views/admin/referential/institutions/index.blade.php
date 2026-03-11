@extends('layouts.app')

@section('content')
    @include('admin.referential._nav')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Institutions</h1>
        <a href="{{ route('admin.institutions.create') }}" class="btn btn-primary">Nouvelle institution</a>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light"><tr><th>Nom</th><th>Code</th><th>Type</th><th>Pays</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse($institutions as $institution)
                    <tr>
                        <td>{{ $institution->name }}</td>
                        <td>{{ $institution->code }}</td>
                        <td>{{ $institution->type }}</td>
                        <td>{{ $institution->country?->name }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.institutions.edit', $institution) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                            <form method="POST" class="d-inline" action="{{ route('admin.institutions.destroy', $institution) }}">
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
        <div class="card-footer bg-white">{{ $institutions->links() }}</div>
    </div>
@endsection
