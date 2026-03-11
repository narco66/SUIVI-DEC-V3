<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nom</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $country->name ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Code ISO (3)</label>
        <input type="text" name="code_iso" maxlength="3" class="form-control" value="{{ old('code_iso', $country->code_iso ?? '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Region</label>
        <input type="text" name="region" class="form-control" value="{{ old('region', $country->region ?? 'CEEAC') }}">
    </div>
    <div class="col-12">
        <label class="form-label">URL Drapeau</label>
        <input type="url" name="flag_url" class="form-control" value="{{ old('flag_url', $country->flag_url ?? '') }}">
    </div>
</div>
<div class="mt-4 d-flex gap-2">
    <button class="btn btn-primary" type="submit">Enregistrer</button>
    <a href="{{ route('admin.countries.index') }}" class="btn btn-outline-secondary">Annuler</a>
</div>
