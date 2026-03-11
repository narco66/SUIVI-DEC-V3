<div class="row g-3">
    <div class="col-md-6"><label class="form-label">Axe</label><select class="form-select" name="axis_id" required><option value="">--</option>@foreach($axes as $axis)<option value="{{ $axis->id }}" @selected((string) old('axis_id', $planAction->axis_id ?? '') === (string) $axis->id)>{{ $axis->title }}</option>@endforeach</select></div>
    <div class="col-md-3"><label class="form-label">Code</label><input class="form-control" name="code" value="{{ old('code', $planAction->code ?? '') }}" required></div>
    <div class="col-md-3"><label class="form-label">Priorite</label><input type="number" min="1" max="4" class="form-control" name="priority" value="{{ old('priority', $planAction->priority ?? 3) }}" required></div>
    <div class="col-12"><label class="form-label">Titre</label><input class="form-control" name="title" value="{{ old('title', $planAction->title ?? '') }}" required></div>
    <div class="col-md-3"><label class="form-label">Date debut</label><input type="date" class="form-control" name="start_date" value="{{ old('start_date', isset($planAction->start_date) ? $planAction->start_date->format('Y-m-d') : '') }}"></div>
    <div class="col-md-3"><label class="form-label">Date fin</label><input type="date" class="form-control" name="end_date" value="{{ old('end_date', isset($planAction->end_date) ? $planAction->end_date->format('Y-m-d') : '') }}"></div>
    <div class="col-md-3"><label class="form-label">Statut</label>@php $status = old('status', $planAction->status ?? 'draft'); @endphp<select class="form-select" name="status">@foreach(['draft','active','completed','blocked','cancelled'] as $value)<option value="{{ $value }}" @selected($status === $value)>{{ $value }}</option>@endforeach</select></div>
    <div class="col-md-3"><label class="form-label">Progression</label><input type="number" min="0" max="100" step="0.01" class="form-control" name="progress_rate" value="{{ old('progress_rate', $planAction->progress_rate ?? 0) }}"></div>
    <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" rows="3" name="description">{{ old('description', $planAction->description ?? '') }}</textarea></div>
</div>
<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Enregistrer</button><a class="btn btn-outline-secondary" href="{{ route('admin.plan-actions.index') }}">Annuler</a></div>
