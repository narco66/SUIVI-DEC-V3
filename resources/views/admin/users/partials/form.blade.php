<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="name">Nom</label>
        <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user?->name) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="email">Email</label>
        <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user?->email) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="phone">Telephone</label>
        <input id="phone" name="phone" type="text" class="form-control" value="{{ old('phone', $user?->phone) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label" for="country_id">Etat membre</label>
        <select id="country_id" name="country_id" class="form-select">
            <option value="">--</option>
            @foreach($countries as $country)
                <option value="{{ $country->id }}" @selected((string) old('country_id', $user?->country_id) === (string) $country->id)>{{ $country->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="institution_id">Institution</label>
        <select id="institution_id" name="institution_id" class="form-select">
            <option value="">--</option>
            @foreach($institutions as $institution)
                <option value="{{ $institution->id }}" @selected((string) old('institution_id', $user?->institution_id) === (string) $institution->id)>{{ $institution->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="department_id">Departement</label>
        <select id="department_id" name="department_id" class="form-select">
            <option value="">--</option>
            @foreach($departments as $department)
                <option value="{{ $department->id }}" @selected((string) old('department_id', $user?->department_id) === (string) $department->id)>{{ $department->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="direction_id">Direction</label>
        <select id="direction_id" name="direction_id" class="form-select">
            <option value="">--</option>
            @foreach($directions as $direction)
                <option value="{{ $direction->id }}" @selected((string) old('direction_id', $user?->direction_id) === (string) $direction->id)>{{ $direction->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="timezone">Fuseau horaire</label>
        <input id="timezone" name="timezone" type="text" class="form-control" value="{{ old('timezone', $user?->timezone ?? 'Africa/Libreville') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label" for="locale">Locale</label>
        <input id="locale" name="locale" type="text" class="form-control" value="{{ old('locale', $user?->locale ?? 'fr') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label" for="password">Mot de passe {{ $user ? '(laisser vide pour conserver)' : '' }}</label>
        <input id="password" name="password" type="password" class="form-control" {{ $user ? '' : 'required' }}>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="password_confirmation">Confirmation mot de passe</label>
        <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" {{ $user ? '' : 'required' }}>
    </div>
    <div class="col-md-6">
        <label class="form-label">Roles</label>
        <select name="roles[]" class="form-select" multiple size="6">
            @php
                $currentRoles = collect(old('roles', $user?->roles?->pluck('name')->all() ?? []));
            @endphp
            @foreach($roles as $role)
                <option value="{{ $role->name }}" @selected($currentRoles->contains($role->name))>{{ $role->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6 d-flex flex-column justify-content-end gap-2">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="1" id="is_active" name="is_active" @checked(old('is_active', $user?->is_active ?? true))>
            <label class="form-check-label" for="is_active">Compte actif</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="1" id="must_change_password" name="must_change_password" @checked(old('must_change_password', $user?->must_change_password ?? true))>
            <label class="form-check-label" for="must_change_password">Exiger le changement de mot de passe</label>
        </div>
    </div>
</div>
<div class="mt-4 d-flex gap-2">
    <button class="btn btn-primary" type="submit">Enregistrer</button>
    <a class="btn btn-outline-secondary" href="{{ route('admin.users.index') }}">Annuler</a>
</div>
