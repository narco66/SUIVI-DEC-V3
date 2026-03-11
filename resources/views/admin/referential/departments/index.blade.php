@extends('layouts.app')

@section('content')
    @include('admin.referential._nav')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Departements</h1>
        <a href="{{ route('admin.departments.create') }}" class="btn btn-primary">Nouveau departement</a>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light"><tr><th>Nom</th><th>Code</th><th>Institution</th><th>Commissaire</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse($departments as $department)
                    <tr>
                        <td>{{ $department->name }}</td>
                        <td>{{ $department->code }}</td>
                        <td>{{ $department->institution?->name }}</td>
                        <td>{{ $department->commissaire?->name }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.departments.edit', $department) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                            <form method="POST" class="d-inline" action="{{ route('admin.departments.destroy', $department) }}">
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
        <div class="card-footer bg-white">{{ $departments->links() }}</div>
    </div>
@endsection
