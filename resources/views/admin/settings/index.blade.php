@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Parametres systeme</h1>
        <a class="btn btn-primary btn-sm" href="{{ route('admin.settings.create') }}">Nouveau parametre</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                <tr>
                    <th>Cle</th>
                    <th>Valeur</th>
                    <th>Chiffre</th>
                    <th>Description</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($settings as $setting)
                    <tr>
                        <td>{{ $setting->key }}</td>
                        <td>
                            @if(($setting->value['encrypted'] ?? false) === true)
                                <span class="text-secondary">[valeur chiffree]</span>
                            @else
                                <code>{{ json_encode($setting->value['payload'] ?? null) }}</code>
                            @endif
                        </td>
                        <td>{{ $setting->is_encrypted ? 'Oui' : 'Non' }}</td>
                        <td>{{ $setting->description }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.settings.edit', $setting) }}">Modifier</a>
                            <form method="POST" class="d-inline" action="{{ route('admin.settings.destroy', $setting) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-4 text-secondary">Aucun parametre.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $settings->links() }}</div>
    </div>
@endsection
