<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nom</label>
        <input type="text" class="form-control" name="name" value="{{ old('name', $organ->name ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Code</label>
        <input type="text" class="form-control" name="code" value="{{ old('code', $organ->code ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Niveau</label>
        <input type="text" class="form-control" name="level" value="{{ old('level', $organ->level ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Organe parent</label>
        <select name="parent_id" class="form-select">
            <option value="">--</option>
            @foreach($parents as $parent)
                <option value="{{ $parent->id }}" @selected((string) old('parent_id', $organ->parent_id ?? '') === (string) $parent->id)>{{ $parent->name }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="mt-4 d-flex gap-2">
    <button class="btn btn-primary" type="submit">Enregistrer</button>
    <a href="{{ route('admin.organs.index') }}" class="btn btn-outline-secondary">Annuler</a>
</div>
