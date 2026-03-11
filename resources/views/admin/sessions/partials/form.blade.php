<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Code</label>
        <input class="form-control" type="text" name="code" value="{{ old('code', $sessionModel->code ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Type</label>
        <input class="form-control" type="text" name="type" value="{{ old('type', $sessionModel->type ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Statut</label>
        @php
            $status = old('status', $sessionModel->status->value ?? 'draft');
            $statusLabels = [
                'draft' => 'Brouillon',
                'planned' => 'Planifiée',
                'held' => 'Tenue',
                'closed' => 'Clôturée',
                'cancelled' => 'Annulée',
            ];
        @endphp
        <select class="form-select" name="status" required>
            @foreach(['draft','planned','held','closed','cancelled'] as $value)
                <option value="{{ $value }}" @selected($status === $value)>{{ $statusLabels[$value] ?? $value }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Titre</label>
        <input class="form-control" type="text" name="title" value="{{ old('title', $sessionModel->title ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Organe</label>
        <select class="form-select" name="organ_id" required>
            <option value="">--</option>
            @foreach($organs as $organ)
                <option value="{{ $organ->id }}" @selected((string) old('organ_id', $sessionModel->organ_id ?? '') === (string) $organ->id)>{{ $organ->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Date debut</label>
        <input class="form-control" type="date" name="date_start" value="{{ old('date_start', isset($sessionModel->date_start) ? $sessionModel->date_start->format('Y-m-d') : '') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Date fin</label>
        <input class="form-control" type="date" name="date_end" value="{{ old('date_end', isset($sessionModel->date_end) ? $sessionModel->date_end->format('Y-m-d') : '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Lieu</label>
        <input class="form-control" type="text" name="location" value="{{ old('location', $sessionModel->location ?? '') }}">
    </div>
    <div class="col-12">
        <label class="form-label">Agenda</label>
        <textarea class="form-control" rows="3" name="agenda">{{ old('agenda', $sessionModel->agenda ?? '') }}</textarea>
    </div>
    <div class="col-12">
        <label class="form-label">Notes</label>
        <textarea class="form-control" rows="3" name="notes">{{ old('notes', $sessionModel->notes ?? '') }}</textarea>
    </div>
</div>
<div class="mt-4 d-flex gap-2">
    <button class="btn btn-primary" type="submit">Enregistrer</button>
    <a class="btn btn-outline-secondary" href="{{ route('admin.sessions.index') }}">Annuler</a>
</div>
