@php
    $documentableTypeMap = [
        \App\Models\Decision::class => 'decision',
        \App\Models\OperationalUpdate::class => 'operational_update',
        \App\Models\CommunitySession::class => 'session',
        \App\Models\ActionPlan::class => 'action_plan',
    ];

    $initialType = 'decision';
    if (isset($document)) {
        $initialType = $documentableTypeMap[$document->documentable_type] ?? 'decision';
    }

    $currentType = old('documentable_type', $initialType);

    $targets = [
        'decision' => $documentables['decision']->map(fn ($item) => ['id' => $item->id, 'label' => "{$item->code} - {$item->title}"])->values(),
        'operational_update' => $documentables['operational_update']->map(fn ($item) => ['id' => $item->id, 'label' => "Suivi #{$item->id} - {$item->status}"])->values(),
        'session' => $documentables['session']->map(fn ($item) => ['id' => $item->id, 'label' => "{$item->code} - {$item->title}"])->values(),
        'action_plan' => $documentables['action_plan']->map(fn ($item) => ['id' => $item->id, 'label' => "{$item->id} - {$item->title}"])->values(),
    ];

    $selectedDocumentableId = (string) old('documentable_id', $document->documentable_id ?? '');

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

<div x-data='@json(["type" => $currentType, "targets" => $targets])'>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="documentable_type">Type cible</label>
            <select id="documentable_type" class="form-select" name="documentable_type" x-model="type" required>
                <option value="decision">Decision</option>
                <option value="operational_update">Suivi operationnel</option>
                <option value="session">Session</option>
                <option value="action_plan">Plan d'action</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="documentable_id">Entite cible</label>
            <select id="documentable_id" class="form-select" name="documentable_id" required>
                <template x-for="entry in (targets[type] || [])" :key="entry.id">
                    <option :value="entry.id" :selected="String(entry.id) === @js($selectedDocumentableId)" x-text="entry.label"></option>
                </template>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="title">Titre</label>
            <input id="title" class="form-control" type="text" name="title" value="{{ old('title', $document->title ?? '') }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="reference">Reference</label>
            <input id="reference" class="form-control" type="text" name="reference" value="{{ old('reference', $document->reference ?? '') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="version">Version</label>
            <input id="version" class="form-control" type="number" name="version" min="1" value="{{ old('version', $document->version ?? 1) }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="classification">Classification</label>
            <select id="classification" class="form-select" name="classification" required>
                @foreach($classifications as $classification)
                    <option value="{{ $classification }}" @selected(old('classification', $document->classification ?? 'internal') === $classification)>
                        {{ $classificationLabels[$classification] ?? $classification }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="status">Statut</label>
            <select id="status" class="form-select" name="status" required>
                @foreach($statuses as $status)
                    <option value="{{ $status }}" @selected(old('status', $document->status ?? 'draft') === $status)>
                        {{ $statusLabels[$status] ?? $status }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-12">
            <label class="form-label" for="description">Description</label>
            <textarea id="description" class="form-control" rows="3" name="description">{{ old('description', $document->description ?? '') }}</textarea>
        </div>

        <div class="col-12">
            <label class="form-label" for="file">Fichier {{ isset($document) ? '(laisser vide pour conserver l\'existant)' : '' }}</label>
            <input id="file" class="form-control" type="file" name="file" {{ isset($document) ? '' : 'required' }}>
        </div>
    </div>
</div>
