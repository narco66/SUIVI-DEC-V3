@extends('layouts.app')
@section('content')
    @php
        $classificationLabels = [
            'public' => 'Public',
            'internal' => 'Interne',
            'confidential' => 'Confidentiel',
            'secret' => 'Secret',
        ];

        $statusLabels = [
            'draft' => 'Brouillon',
            'active' => 'Actif',
            'archived' => 'Archivé',
            'rejected' => 'Rejeté',
        ];
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Documents</h1>
        @can('document.manage')
            <a class="btn btn-primary" href="{{ route('admin.documents.create') }}">Nouveau document</a>
        @endcan
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                <tr>
                    <th>Titre</th>
                    <th>Cible</th>
                    <th>Classification</th>
                    <th>Version</th>
                    <th>Statut</th>
                    <th>Taille</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($documents as $document)
                    <tr>
                        <td>{{ $document->title }}</td>
                        <td>{{ class_basename($document->documentable_type) }} #{{ $document->documentable_id }}</td>
                        <td><span class="badge bg-secondary">{{ $classificationLabels[$document->classification] ?? $document->classification }}</span></td>
                        <td>v{{ $document->version }}</td>
                        <td>{{ $statusLabels[$document->status] ?? $document->status }}</td>
                        <td>{{ number_format($document->size_bytes / 1024, 1) }} KB</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-success" href="{{ route('admin.documents.download', $document) }}">Telecharger</a>
                            @can('document.manage')
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.documents.edit', $document) }}">Modifier</a>
                                <form method="POST" class="d-inline" action="{{ route('admin.documents.destroy', $document) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-secondary">Aucun document.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $documents->links() }}</div>
    </div>
@endsection
