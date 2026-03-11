@php
    $validatableTypeMap = [
        \App\Models\Decision::class => 'decision',
        \App\Models\OperationalUpdate::class => 'operational_update',
    ];

    $initialType = 'decision';
    if (isset($validation)) {
        $initialType = $validatableTypeMap[$validation->validatable_type] ?? 'decision';
    }

    $currentType = old('validatable_type', $initialType);

    $targets = [
        'decision' => $validatables['decision']->map(fn ($item) => ['id' => $item->id, 'label' => "{$item->code} - {$item->title}"])->values(),
        'operational_update' => $validatables['operational_update']->map(fn ($item) => ['id' => $item->id, 'label' => 'Suivi #' . $item->id . ' - ' . optional($item->report_date)->format('Y-m-d')])->values(),
    ];

    $selectedValidatableId = (string) old('validatable_id', $validation->validatable_id ?? '');
@endphp

<div x-data='@json(["type" => $currentType, "targets" => $targets])'>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="workflow_id">Circuit de validation</label>
            <select id="workflow_id" class="form-select" name="workflow_id" required>
                @foreach($workflows as $workflow)
                    <option value="{{ $workflow->id }}" @selected((string) old('workflow_id', $validation->workflow_id ?? '') === (string) $workflow->id)>{{ $workflow->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="validatable_type">Type de cible</label>
            <select id="validatable_type" class="form-select" name="validatable_type" x-model="type" required>
                <option value="decision">Decision</option>
                <option value="operational_update">Suivi operationnel</option>
            </select>
        </div>

        <div class="col-12">
            <label class="form-label" for="validatable_id">Entite cible</label>
            <select id="validatable_id" class="form-select" name="validatable_id" required>
                <template x-for="entry in (targets[type] || [])" :key="entry.id">
                    <option :value="entry.id" :selected="String(entry.id) === @js($selectedValidatableId)" x-text="entry.label"></option>
                </template>
            </select>
        </div>

        <div class="col-12">
            <label class="form-label" for="justification">Justification</label>
            <textarea id="justification" class="form-control" rows="3" name="justification">{{ old('justification', $validation->justification ?? '') }}</textarea>
        </div>
    </div>
</div>
