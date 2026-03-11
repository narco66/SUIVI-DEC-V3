@php
    $trackableTypeMap = [
        \App\Models\PlanAction::class  => 'action',
        \App\Models\Activity::class    => 'activity',
        \App\Models\Deliverable::class => 'deliverable',
    ];

    $initialType = 'action';
    if (isset($operationalUpdate)) {
        $initialType = $trackableTypeMap[$operationalUpdate->trackable_type] ?? 'action';
    }
    $currentType       = old('trackable_type', $initialType);
    $selectedId        = (string) old('trackable_id', $operationalUpdate->trackable_id ?? '');
@endphp

<div x-data="{ type: '{{ $currentType }}' }">
    <div class="row g-3">

        {{-- Type d'entite --}}
        <div class="col-md-4">
            <label class="form-label fw-500" for="trackable_type">Type d'entite <span class="text-danger">*</span></label>
            <select id="trackable_type" class="form-select" name="trackable_type"
                    x-model="type" required>
                <option value="action" @selected($currentType === 'action')>Action</option>
                <option value="activity" @selected($currentType === 'activity')>Activite</option>
                <option value="deliverable" @selected($currentType === 'deliverable')>Livrable</option>
            </select>
        </div>

        {{-- Entite cible — rendu serveur, visibility Alpine --}}
        <div class="col-md-8">
            <label class="form-label fw-500" for="trackable_id_action">Entite cible <span class="text-danger">*</span></label>

            {{-- Actions --}}
            <select id="trackable_id_action"
                    class="form-select"
                    name="trackable_id"
                    x-show="type === 'action'"
                    x-bind:disabled="type !== 'action'"
                    @if($currentType !== 'action') style="display:none" disabled @endif
                    @if($currentType === 'action') required @endif>
                <option value="">Selectionner une action</option>
                @foreach($trackables['action'] as $item)
                    <option value="{{ $item->id }}"
                        @selected($currentType === 'action' && $selectedId === (string) $item->id)>
                        {{ $item->code }} — {{ $item->title }}
                    </option>
                @endforeach
            </select>

            {{-- Activites --}}
            <select id="trackable_id_activity"
                    class="form-select"
                    name="trackable_id"
                    x-show="type === 'activity'"
                    x-bind:disabled="type !== 'activity'"
                    @if($currentType !== 'activity') style="display:none" disabled @endif
                    @if($currentType === 'activity') required @endif>
                <option value="">Selectionner une activite</option>
                @foreach($trackables['activity'] as $item)
                    <option value="{{ $item->id }}"
                        @selected($currentType === 'activity' && $selectedId === (string) $item->id)>
                        {{ $item->code }} — {{ $item->title }}
                    </option>
                @endforeach
            </select>

            {{-- Livrables --}}
            <select id="trackable_id_deliverable"
                    class="form-select"
                    name="trackable_id"
                    x-show="type === 'deliverable'"
                    x-bind:disabled="type !== 'deliverable'"
                    @if($currentType !== 'deliverable') style="display:none" disabled @endif
                    @if($currentType === 'deliverable') required @endif>
                <option value="">Selectionner un livrable</option>
                @foreach($trackables['deliverable'] as $item)
                    <option value="{{ $item->id }}"
                        @selected($currentType === 'deliverable' && $selectedId === (string) $item->id)>
                        {{ $item->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label fw-500" for="report_date">Date de rapport <span class="text-danger">*</span></label>
            <input id="report_date" class="form-control @error('report_date') is-invalid @enderror"
                   type="date" name="report_date"
                   value="{{ old('report_date', isset($operationalUpdate) && $operationalUpdate->report_date ? $operationalUpdate->report_date->format('Y-m-d') : '') }}"
                   required>
            @error('report_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label fw-500" for="status">Statut <span class="text-danger">*</span></label>
            <select id="status" class="form-select @error('status') is-invalid @enderror" name="status" required>
                @foreach([
                    'not_started' => 'Non demarre',
                    'in_progress' => 'En cours',
                    'at_risk'     => 'A risque',
                    'blocked'     => 'Bloque',
                    'completed'   => 'Acheve',
                    'cancelled'   => 'Annule',
                ] as $val => $lbl)
                    <option value="{{ $val }}"
                        @selected(old('status', $operationalUpdate->status ?? 'in_progress') === $val)>
                        {{ $lbl }}
                    </option>
                @endforeach
            </select>
            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label fw-500" for="progress_rate">Avancement (%)</label>
            <input id="progress_rate" class="form-control @error('progress_rate') is-invalid @enderror"
                   type="number" min="0" max="100" step="1" name="progress_rate"
                   value="{{ old('progress_rate', (int) ($operationalUpdate->progress_rate ?? 0)) }}" required>
            @error('progress_rate')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label class="form-label fw-500" for="actor_assignment_id">Affectation liee</label>
            <select id="actor_assignment_id" class="form-select" name="actor_assignment_id">
                <option value="">Aucune</option>
                @foreach($assignments as $assignment)
                    <option value="{{ $assignment->id }}"
                        @selected((string) old('actor_assignment_id', $operationalUpdate->actor_assignment_id ?? '') === (string) $assignment->id)>
                        #{{ $assignment->id }} - {{ $assignment->type ?? '' }} - User {{ $assignment->user_id }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-500" for="validation_state">Etat de validation</label>
            <select id="validation_state" class="form-select" name="validation_state">
                @foreach([
                    'draft'     => 'Brouillon',
                    'submitted' => 'Soumis',
                    'approved'  => 'Approuve',
                    'rejected'  => 'Rejete',
                ] as $val => $lbl)
                    <option value="{{ $val }}"
                        @selected(old('validation_state', $operationalUpdate->validation_state ?? 'draft') === $val)>
                        {{ $lbl }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-500" for="next_due_date">Echeance suivante</label>
            <input id="next_due_date" class="form-control" type="date" name="next_due_date"
                   value="{{ old('next_due_date', isset($operationalUpdate) && $operationalUpdate->next_due_date ? $operationalUpdate->next_due_date->format('Y-m-d') : '') }}">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-500" for="evidence">Preuves / references</label>
            <input id="evidence" class="form-control" type="text" name="evidence"
                   value="{{ old('evidence', $operationalUpdate->evidence ?? '') }}"
                   placeholder="Liens, numeros de document...">
        </div>

        <div class="col-12">
            <label class="form-label fw-500" for="achievements">Realisations</label>
            <textarea id="achievements" class="form-control" rows="2" name="achievements"
                      placeholder="Avancees constatees depuis le dernier rapport...">{{ old('achievements', $operationalUpdate->achievements ?? '') }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label fw-500" for="blockers">Blocages</label>
            <textarea id="blockers" class="form-control" rows="2" name="blockers"
                      placeholder="Obstacles rencontres...">{{ old('blockers', $operationalUpdate->blockers ?? '') }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label fw-500" for="risks">Risques</label>
            <textarea id="risks" class="form-control" rows="2" name="risks"
                      placeholder="Risques identifies...">{{ old('risks', $operationalUpdate->risks ?? '') }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label fw-500" for="corrective_actions">Mesures correctives</label>
            <textarea id="corrective_actions" class="form-control" rows="2" name="corrective_actions"
                      placeholder="Actions correctrices prevues...">{{ old('corrective_actions', $operationalUpdate->corrective_actions ?? '') }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label fw-500" for="next_step">Prochaine etape</label>
            <textarea id="next_step" class="form-control" rows="2" name="next_step"
                      placeholder="Prochaine action planifiee...">{{ old('next_step', $operationalUpdate->next_step ?? '') }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label fw-500" for="validation_comment">Commentaire de validation</label>
            <textarea id="validation_comment" class="form-control" rows="2" name="validation_comment"
                      placeholder="Remarques du validateur...">{{ old('validation_comment', $operationalUpdate->validation_comment ?? '') }}</textarea>
        </div>

    </div>
</div>