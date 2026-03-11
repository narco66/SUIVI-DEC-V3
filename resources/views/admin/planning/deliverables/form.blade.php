<div class="row g-3">
    <div class="col-md-6"><label class="form-label">Activite</label><select class="form-select" name="activity_id" required><option value="">--</option>@foreach($activities as $activity)<option value="{{ $activity->id }}" @selected((string) old('activity_id', $deliverable->activity_id ?? '') === (string) $activity->id)>{{ $activity->title }}</option>@endforeach</select></div>
    <div class="col-md-6"><label class="form-label">Titre</label><input class="form-control" name="title" value="{{ old('title', $deliverable->title ?? '') }}" required></div>
    <div class="col-md-4"><label class="form-label">Date prevue</label><input type="date" class="form-control" name="expected_date" value="{{ old('expected_date', isset($deliverable->expected_date) ? $deliverable->expected_date->format('Y-m-d') : '') }}"></div>
    <div class="col-md-4"><label class="form-label">Statut</label>@php $status = old('status', $deliverable->status ?? 'pending'); @endphp<select class="form-select" name="status">@foreach(['pending','submitted','validated','rejected'] as $value)<option value="{{ $value }}" @selected($status === $value)>{{ $value }}</option>@endforeach</select></div>
    <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" rows="3" name="description">{{ old('description', $deliverable->description ?? '') }}</textarea></div>
</div>
<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Enregistrer</button><a class="btn btn-outline-secondary" href="{{ route('admin.deliverables.index') }}">Annuler</a></div>
