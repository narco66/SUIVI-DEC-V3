<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Institution</label>
        <select class="form-select" name="institution_id" required>
            <option value="">--</option>
            @foreach($institutions as $institution)
                <option value="{{ $institution->id }}" @selected((string) old('institution_id', $department->institution_id ?? '') === (string) $institution->id)>{{ $institution->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Commissaire</label>
        <select class="form-select" name="commissaire_id">
            <option value="">--</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}" @selected((string) old('commissaire_id', $department->commissaire_id ?? '') === (string) $user->id)>{{ $user->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Nom</label>
        <input type="text" class="form-control" name="name" value="{{ old('name', $department->name ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Code</label>
        <input type="text" class="form-control" name="code" value="{{ old('code', $department->code ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Type</label>
        <input type="text" class="form-control" name="type" value="{{ old('type', $department->type ?? '') }}">
    </div>
</div>
<div class="mt-4 d-flex gap-2">
    <button class="btn btn-primary" type="submit">Enregistrer</button>
    <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-secondary">Annuler</a>
</div>
