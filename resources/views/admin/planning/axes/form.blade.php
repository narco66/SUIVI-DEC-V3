<div class="row g-3">
    <div class="col-md-6"><label class="form-label">Plan d'action</label>
        <select class="form-select" name="action_plan_id" required>
            <option value="">--</option>
            @foreach($actionPlans as $plan)
                <option value="{{ $plan->id }}" @selected((string) old('action_plan_id', $axis->action_plan_id ?? '') === (string) $plan->id)>{{ $plan->title }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3"><label class="form-label">Code</label><input class="form-control" name="code" value="{{ old('code', $axis->code ?? '') }}" required></div>
    <div class="col-md-3"><label class="form-label">Ordre</label><input type="number" min="1" class="form-control" name="order" value="{{ old('order', $axis->order ?? 1) }}" required></div>
    <div class="col-12"><label class="form-label">Titre</label><input class="form-control" name="title" value="{{ old('title', $axis->title ?? '') }}" required></div>
    <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" rows="3" name="description">{{ old('description', $axis->description ?? '') }}</textarea></div>
</div>
<div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Enregistrer</button><a class="btn btn-outline-secondary" href="{{ route('admin.axes.index') }}">Annuler</a></div>
