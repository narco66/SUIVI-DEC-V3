@extends('layouts.app')

@section('content')
    @include('admin.referential._nav')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Etats membres</h1>
        <a href="{{ route('admin.countries.create') }}" class="btn btn-primary">Nouvel etat</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                <tr><th>Nom</th><th>Code ISO</th><th>Region</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                @forelse($countries as $country)
                    <tr>
                        <td>{{ $country->name }}</td>
                        <td>{{ $country->code_iso }}</td>
                        <td>{{ $country->region }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.countries.edit', $country) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                            <form method="POST" class="d-inline" action="{{ route('admin.countries.destroy', $country) }}">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ?')" type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-4 text-secondary">Aucun enregistrement.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $countries->links() }}</div>
    </div>
@endsection
