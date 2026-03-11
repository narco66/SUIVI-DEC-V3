<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Decision</label>
        <select class="form-select" name="decision_id" required>
            <option value="">--</option>
            @foreach($decisions as $decision)
                <option value="{{ $decision->id }}" @selected((string) old('decision_id', $actionPlan->decision_id ?? '') === (string) $decision->id)>{{ $decision->code }} - {{ $decision->title }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Titre</label>
        <input class="form-control" type="text" name="title" value="{{ old('title', $actionPlan->title ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Date debut</label>
        <input class="form-control" type="date" name="start_date" value="{{ old('start_date', isset($actionPlan->start_date) ? $actionPlan->start_date->format('Y-m-d') : '') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Date fin</label>
        <input class="form-control" type="date" name="end_date" value="{{ old('end_date', isset($actionPlan->end_date) ? $actionPlan->end_date->format('Y-m-d') : '') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Statut</label>
        @php $status = old('status', $actionPlan->status ?? 'draft'); @endphp
        <select class="form-select" name="status">
            @foreach(['draft','active','completed','cancelled'] as $value)
                <option value="{{ $value }}" @selected($status === $value)>{{ $value }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea class="form-control" rows="3" name="description">{{ old('description', $actionPlan->description ?? '') }}</textarea>
    </div>
</div>
<div class="mt-4 d-flex gap-2">
    <button class="btn btn-primary" type="submit">Enregistrer</button>
    <a class="btn btn-outline-secondary" href="{{ route('admin.action-plans.index') }}">Annuler</a>
</div>
