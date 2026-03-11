@php
    $selectedType = old('entity_type', $assignment?->assignable_type ? match($assignment->assignable_type) {
        \App\Models\CommunitySession::class => 'session',
        \App\Models\Decision::class => 'decision',
        \App\Models\PlanAction::class => 'action',
        \App\Models\Activity::class => 'activity',
        default => 'session',
    } : 'session');

    $selectedEntityId = old('entity_id', $assignment?->assignable_id);
@endphp

<div
    x-data="{
        entityType: @js($selectedType),
        entityId: @js((string) $selectedEntityId),
        entities: @js([
            'session' => $entities['session']->map(fn($e) => ['id' => (string) $e->id, 'label' => $e->code.' - '.$e->title])->values(),
            'decision' => $entities['decision']->map(fn($e) => ['id' => (string) $e->id, 'label' => $e->code.' - '.$e->title])->values(),
            'action' => $entities['action']->map(fn($e) => ['id' => (string) $e->id, 'label' => $e->code.' - '.$e->title])->values(),
            'activity' => $entities['activity']->map(fn($e) => ['id' => (string) $e->id, 'label' => $e->code.' - '.$e->title])->values(),
        ])
    }"
    class="row g-3"
>
    <div class="col-md-4">
        <label class="form-label">Type d'entite</label>
        <select class="form-select" name="entity_type" x-model="entityType" @change="entityId = ''" required>
            <option value="session">Session</option>
            <option value="decision">Decision</option>
            <option value="action">Action</option>
            <option value="activity">Activite</option>
        </select>
    </div>
    <div class="col-md-8">
        <label class="form-label">Entite</label>
        <select class="form-select" name="entity_id" x-model="entityId" required>
            <option value="">--</option>
            <template x-for="option in (entities[entityType] || [])" :key="option.id">
                <option :value="option.id" x-text="option.label"></option>
            </template>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Acteur (utilisateur)</label>
        <select class="form-select" name="user_id" required>
            <option value="">--</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}" @selected((string) old('user_id', $assignment?->user_id) === (string) $user->id)>{{ $user->name }} ({{ $user->email }})</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label">Type de responsabilite</label>
        <select class="form-select" name="type" required>
            @foreach($types as $type)
                <option value="{{ $type }}" @selected(old('type', $assignment?->type ?? 'owner') === $type)>{{ $type }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Pays</label>
        <select class="form-select" name="country_id">
            <option value="">--</option>
            @foreach($countries as $country)
                <option value="{{ $country->id }}" @selected((string) old('country_id', $assignment?->country_id) === (string) $country->id)>{{ $country->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Institution</label>
        <select class="form-select" name="institution_id">
            <option value="">--</option>
            @foreach($institutions as $institution)
                <option value="{{ $institution->id }}" @selected((string) old('institution_id', $assignment?->institution_id) === (string) $institution->id)>{{ $institution->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Date debut</label>
        <input type="date" class="form-control" name="start_date" value="{{ old('start_date', isset($assignment?->start_date) ? $assignment->start_date->format('Y-m-d') : '') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Date fin</label>
        <input type="date" class="form-control" name="end_date" value="{{ old('end_date', isset($assignment?->end_date) ? $assignment->end_date->format('Y-m-d') : '') }}">
    </div>
    <div class="col-12">
        <label class="form-label">Notes</label>
        <textarea class="form-control" rows="3" name="notes">{{ old('notes', $assignment?->notes) }}</textarea>
    </div>
</div>
<div class="mt-4 d-flex gap-2">
    <button class="btn btn-primary" type="submit">Enregistrer</button>
    <a class="btn btn-outline-secondary" href="{{ route('admin.assignments.index') }}">Annuler</a>
</div>
