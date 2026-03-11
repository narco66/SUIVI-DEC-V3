<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label" for="key">Cle</label>
        <input id="key" class="form-control" name="key" required value="{{ old('key', $setting->key ?? '') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label" for="type">Type</label>
        @php
            $currentType = old('type', 'string');
            if(isset($setting) && is_array($setting->value) && array_key_exists('payload', $setting->value)) {
                $payload = $setting->value['payload'];
                $currentType = is_bool($payload) ? 'boolean' : (is_numeric($payload) ? 'number' : (is_array($payload) ? 'json' : 'string'));
            }
        @endphp
        <select id="type" class="form-select" name="type">
            <option value="string" @selected($currentType === 'string')>string</option>
            <option value="number" @selected($currentType === 'number')>number</option>
            <option value="boolean" @selected($currentType === 'boolean')>boolean</option>
            <option value="json" @selected($currentType === 'json')>json</option>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label d-block">Chiffrement</label>
        <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" value="1" id="is_encrypted" name="is_encrypted" @checked(old('is_encrypted', $setting->is_encrypted ?? false))>
            <label class="form-check-label" for="is_encrypted">Chiffrer la valeur</label>
        </div>
    </div>

    <div class="col-12">
        <label class="form-label" for="value">Valeur</label>
        @php
            $initialValue = '';
            if (isset($setting) && is_array($setting->value) && ($setting->value['encrypted'] ?? false) !== true) {
                $initialValue = is_array($setting->value['payload'] ?? null)
                    ? json_encode($setting->value['payload'])
                    : (string) ($setting->value['payload'] ?? '');
            }
        @endphp
        <textarea id="value" class="form-control" rows="4" name="value">{{ old('value', $initialValue) }}</textarea>
    </div>

    <div class="col-12">
        <label class="form-label" for="description">Description</label>
        <input id="description" class="form-control" name="description" value="{{ old('description', $setting->description ?? '') }}">
    </div>
</div>
