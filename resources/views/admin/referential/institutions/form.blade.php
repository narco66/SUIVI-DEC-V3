<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nom</label>
        <input type="text" class="form-control" name="name" value="{{ old('name', $institution->name ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Code</label>
        <input type="text" class="form-control" name="code" value="{{ old('code', $institution->code ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Type</label>
        <input type="text" class="form-control" name="type" value="{{ old('type', $institution->type ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Pays</label>
        <select name="country_id" class="form-select">
            <option value="">--</option>
            @foreach($countries as $country)
                <option value="{{ $country->id }}" @selected((string) old('country_id', $institution->country_id ?? '') === (string) $country->id)>{{ $country->name }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="mt-4 d-flex gap-2">
    <button class="btn btn-primary" type="submit">Enregistrer</button>
    <a href="{{ route('admin.institutions.index') }}" class="btn btn-outline-secondary">Annuler</a>
</div>
