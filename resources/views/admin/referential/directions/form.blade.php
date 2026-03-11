<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Departement</label>
        <select class="form-select" name="department_id" required>
            <option value="">--</option>
            @foreach($departments as $department)
                <option value="{{ $department->id }}" @selected((string) old('department_id', $direction->department_id ?? '') === (string) $department->id)>{{ $department->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Directeur</label>
        <select class="form-select" name="director_id">
            <option value="">--</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}" @selected((string) old('director_id', $direction->director_id ?? '') === (string) $user->id)>{{ $user->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-8">
        <label class="form-label">Nom</label>
        <input type="text" class="form-control" name="name" value="{{ old('name', $direction->name ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Code</label>
        <input type="text" class="form-control" name="code" value="{{ old('code', $direction->code ?? '') }}" required>
    </div>
</div>
<div class="mt-4 d-flex gap-2">
    <button class="btn btn-primary" type="submit">Enregistrer</button>
    <a href="{{ route('admin.directions.index') }}" class="btn btn-outline-secondary">Annuler</a>
</div>
