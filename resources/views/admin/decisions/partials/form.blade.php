{{-- ── Informations de base ── --}}
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label fw-500">Code <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('code') is-invalid @enderror"
               name="code" value="{{ old('code', $decision->code ?? '') }}"
               required placeholder="Ex : DEC-2024-001">
        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-8">
        <label class="form-label fw-500">Titre <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('title') is-invalid @enderror"
               name="title" value="{{ old('title', $decision->title ?? '') }}"
               required placeholder="Intitule complet de la decision">
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-500">Session <span class="text-danger">*</span></label>
        <select class="form-select @error('session_id') is-invalid @enderror" name="session_id" required>
            <option value="">Selectionner</option>
            @foreach($sessions as $session)
                <option value="{{ $session->id }}"
                    @selected((string) old('session_id', $decision->session_id ?? '') === (string) $session->id)>
                    {{ $session->code }} - {{ $session->title }}
                </option>
            @endforeach
        </select>
        @error('session_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-500">Type <span class="text-danger">*</span></label>
        <select class="form-select @error('type_id') is-invalid @enderror" name="type_id" required>
            <option value="">Selectionner</option>
            @foreach($types as $type)
                <option value="{{ $type->id }}"
                    @selected((string) old('type_id', $decision->type_id ?? '') === (string) $type->id)>
                    {{ $type->name }}
                </option>
            @endforeach
        </select>
        @error('type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-500">Categorie</label>
        <select class="form-select" name="category_id">
            <option value="">Aucune</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    @selected((string) old('category_id', $decision->category_id ?? '') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-500">Priorite <span class="text-danger">*</span></label>
        <select class="form-select @error('priority') is-invalid @enderror" name="priority" required>
            @foreach([1 => 'P1 - Urgente', 2 => 'P2 - Haute', 3 => 'P3 - Normale', 4 => 'P4 - Basse'] as $v => $lbl)
                <option value="{{ $v }}"
                    @selected((string) old('priority', $decision->priority ?? 3) === (string) $v)>
                    {{ $lbl }}
                </option>
            @endforeach
        </select>
        @error('priority')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-500">Statut <span class="text-danger">*</span></label>
        @php $currentStatus = old('status', $decision->status->value ?? 'draft'); @endphp
        <select class="form-select @error('status') is-invalid @enderror" name="status" required>
            @foreach([
                'draft'       => 'Brouillon',
                'active'      => 'Active',
                'in_progress' => 'En cours',
                'validated'   => 'Validee',
                'closed'      => 'Cloturee',
                'cancelled'   => 'Annulee',
            ] as $value => $label)
                <option value="{{ $value }}" @selected($currentStatus === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-500">Progression (%)</label>
        <input type="number" min="0" max="100" step="1"
               class="form-control @error('progress_rate') is-invalid @enderror"
               name="progress_rate"
               value="{{ old('progress_rate', (int) ($decision->progress_rate ?? 0)) }}">
        @error('progress_rate')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-500">Domaine</label>
        <select class="form-select" name="domain_id">
            <option value="">Aucun</option>
            @foreach($domains as $domain)
                <option value="{{ $domain->id }}"
                    @selected((string) old('domain_id', $decision->domain_id ?? '') === (string) $domain->id)>
                    {{ $domain->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-500">Institution responsable</label>
        <select class="form-select" name="institution_id">
            <option value="">Aucune</option>
            @foreach($institutions as $institution)
                <option value="{{ $institution->id }}"
                    @selected((string) old('institution_id', $decision->institution_id ?? '') === (string) $institution->id)>
                    {{ $institution->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-500">Date d'adoption</label>
        <input type="date" class="form-control @error('date_adoption') is-invalid @enderror"
               name="date_adoption"
               value="{{ old('date_adoption', isset($decision->date_adoption) ? $decision->date_adoption->format('Y-m-d') : '') }}">
        @error('date_adoption')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-500">Date d'echeance</label>
        <input type="date" class="form-control @error('date_echeance') is-invalid @enderror"
               name="date_echeance"
               value="{{ old('date_echeance', isset($decision->date_echeance) ? $decision->date_echeance->format('Y-m-d') : '') }}">
        @error('date_echeance')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label fw-500">Base juridique</label>
        <input type="text" class="form-control" name="legal_basis"
               placeholder="Ex : Article 15 du Traite de Libreville"
               value="{{ old('legal_basis', $decision->legal_basis ?? '') }}">
    </div>
    <div class="col-12">
        <label class="form-label fw-500">Resume</label>
        <textarea class="form-control" rows="2" name="summary"
                  placeholder="Resume executif">{{ old('summary', $decision->summary ?? '') }}</textarea>
    </div>
    <div class="col-12">
        <label class="form-label fw-500">Description</label>
        <textarea class="form-control" rows="4" name="description"
                  placeholder="Description complete, contexte, portee...">{{ old('description', $decision->description ?? '') }}</textarea>
    </div>
</div>

{{-- ── Section document scanne ── --}}
<hr class="my-4">
<h6 class="fw-600 mb-1">
    <i class="bi bi-file-earmark-pdf me-2 text-primary"></i>Version scannee de la decision
</h6>
<p class="text-muted mb-3" style="font-size:.82rem">
    Joignez le document officiel signe et tamponne (PDF, JPG, PNG, TIFF - max. 20 Mo).
    Chaque depot cree une nouvelle version horodatee et verifiee (SHA-256).
</p>

{{-- Documents existants --}}
@if(isset($scannedDocuments) && $scannedDocuments->isNotEmpty())
    <div class="mb-3">
        <div class="d-flex flex-column gap-2">
            @foreach($scannedDocuments as $doc)
                @php
                    $icon = str_contains($doc->mime_type, 'pdf')
                        ? 'bi-file-earmark-pdf text-danger'
                        : (str_contains($doc->mime_type, 'image')
                            ? 'bi-file-earmark-image text-success'
                            : 'bi-file-earmark text-secondary');
                    $kb = $doc->size_bytes / 1024;
                    $sizeStr = $kb >= 1024
                        ? number_format($kb / 1024, 1).' Mo'
                        : round($kb).' Ko';
                @endphp
                <div class="d-flex align-items-center gap-3 p-2 px-3 rounded border"
                     style="background:#f8f9fa">
                    <i class="bi {{ $icon }} flex-shrink-0" style="font-size:1.5rem"></i>
                    <div class="flex-grow-1 min-w-0">
                        <div class="fw-500 text-truncate" style="font-size:.88rem">
                            {{ $doc->original_name }}
                        </div>
                        <div class="text-muted" style="font-size:.75rem">
                            <span class="badge bg-primary-subtle text-primary me-1">v{{ $doc->version }}</span>
                            {{ $sizeStr }}
                            &nbsp;&middot;&nbsp;
                            <i class="bi bi-calendar3 me-1"></i>{{ $doc->created_at->format('d/m/Y H:i') }}
                            @if($doc->uploader)
                                &nbsp;&middot;&nbsp;
                                <i class="bi bi-person me-1"></i>{{ $doc->uploader->name }}
                            @endif
                            <i class="bi bi-shield-check text-success ms-2" title="SHA-256 verifie"></i>
                        </div>
                    </div>
                    <div class="d-flex gap-1 flex-shrink-0">
                        <a href="{{ route('admin.documents.download', $doc) }}"
                           class="btn btn-sm btn-outline-primary" title="Telecharger" target="_blank">
                            <i class="bi bi-download"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.documents.destroy', $doc) }}"
                              onsubmit="return confirm('Supprimer cette version ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

{{-- Zone drag & drop --}}
<div class="scan-upload-zone @error('scanned_document') border-danger @enderror"
     id="scanDropZone"
     onclick="document.getElementById('scannedDocumentInput').click()"
     role="button" tabindex="0">
    <div class="scan-upload-icon"><i class="bi bi-cloud-arrow-up"></i></div>
    <div class="scan-upload-text">
        @if(isset($scannedDocuments) && $scannedDocuments->isNotEmpty())
            <strong>Deposer une nouvelle version</strong> ou cliquer pour choisir
        @else
            <strong>Deposer le scan ici</strong> ou cliquer pour choisir un fichier
        @endif
    </div>
    <div class="scan-upload-hint">PDF, JPG, PNG, TIFF &middot; max. 20 Mo</div>
    <div class="scan-upload-preview d-none" id="scanPreview">
        <i class="bi bi-file-earmark-check text-success me-2" style="font-size:1.2rem"></i>
        <span id="scanFileName" class="fw-500" style="font-size:.88rem"></span>
        <span id="scanFileSize" class="text-muted ms-2" style="font-size:.8rem"></span>
    </div>
</div>
<input type="file" id="scannedDocumentInput" name="scanned_document"
       accept=".pdf,.jpg,.jpeg,.png,.tif,.tiff" class="d-none">
@error('scanned_document')
    <div class="text-danger mt-1" style="font-size:.83rem">
        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
    </div>
@enderror

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg me-1"></i>Enregistrer
    </button>
    <a href="{{ route('admin.decisions.index') }}" class="btn btn-outline-secondary">Annuler</a>
</div>

@push('scripts')
<script>
(function () {
    const input   = document.getElementById('scannedDocumentInput');
    const zone    = document.getElementById('scanDropZone');
    const preview = document.getElementById('scanPreview');
    const nameEl  = document.getElementById('scanFileName');
    const sizeEl  = document.getElementById('scanFileSize');
    if (!input || !zone) return;
    function formatSize(bytes) {
        if (bytes >= 1048576) return (bytes / 1048576).toFixed(1) + ' Mo';
        return Math.round(bytes / 1024) + ' Ko';
    }
    function showPreview(file) {
        nameEl.textContent = file.name;
        sizeEl.textContent = '(' + formatSize(file.size) + ')';
        preview.classList.remove('d-none');
        zone.classList.add('scan-upload-zone--selected');
    }
    input.addEventListener('change', function () {
        if (this.files[0]) showPreview(this.files[0]);
    });
    zone.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') input.click();
    });
    zone.addEventListener('dragover', function (e) {
        e.preventDefault();
        this.classList.add('scan-upload-zone--drag');
    });
    zone.addEventListener('dragleave', function (e) {
        if (!this.contains(e.relatedTarget)) this.classList.remove('scan-upload-zone--drag');
    });
    zone.addEventListener('drop', function (e) {
        e.preventDefault();
        this.classList.remove('scan-upload-zone--drag');
        const file = e.dataTransfer.files[0];
        if (!file) return;
        const dt = new DataTransfer();
        dt.items.add(file);
        input.files = dt.files;
        showPreview(file);
    });
})();
</script>
@endpush