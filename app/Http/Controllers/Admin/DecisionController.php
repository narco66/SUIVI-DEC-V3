<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDecisionRequest;
use App\Http\Requests\Admin\UpdateDecisionRequest;
use App\Models\CommunitySession;
use App\Models\Decision;
use App\Models\DecisionCategory;
use App\Models\DecisionType;
use App\Models\Document;
use App\Models\Domain;
use App\Models\Institution;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class DecisionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:decision.manage');
    }

    public function index(): View
    {
        $decisions = Decision::query()
            ->with(['session', 'type', 'category', 'domain', 'institution'])
            ->latest()
            ->paginate(15);

        return view('admin.decisions.index', compact('decisions'));
    }

    public function create(): View
    {
        return view('admin.decisions.create', $this->formData());
    }

    public function store(StoreDecisionRequest $request): RedirectResponse
    {
        $decision = Decision::query()->create([
            ...$request->validated(),
            'created_by'    => $request->user()?->id,
            'progress_rate' => (float) $request->input('progress_rate', 0),
        ]);

        if ($request->hasFile('scanned_document')) {
            $this->attachScannedDocument($decision, $request->file('scanned_document'), $request->user()->id);
        }

        return redirect()->route('admin.decisions.index')->with('status', 'Decision creee.');
    }

    public function edit(Decision $decision): View
    {
        $data = $this->formData();
        $data['decision']         = $decision;
        $data['scannedDocuments'] = $decision->documents()
            ->orderByDesc('version')
            ->get();

        return view('admin.decisions.edit', $data);
    }

    public function update(UpdateDecisionRequest $request, Decision $decision): RedirectResponse
    {
        $decision->update([
            ...$request->validated(),
            'progress_rate' => (float) $request->input('progress_rate', 0),
        ]);

        if ($request->hasFile('scanned_document')) {
            $this->attachScannedDocument($decision, $request->file('scanned_document'), $request->user()->id);
        }

        return redirect()->route('admin.decisions.index')->with('status', 'Decision mise a jour.');
    }

    public function destroy(Decision $decision): RedirectResponse
    {
        $decision->delete();

        return redirect()->route('admin.decisions.index')->with('status', 'Decision supprimee.');
    }

    /* ─────────────────────────────────────────────────────────
     | Private helpers
     ───────────────────────────────────────────────────────── */

    private function attachScannedDocument(Decision $decision, UploadedFile $file, int $userId): void
    {
        $nextVersion = $decision->documents()->max('version') + 1;
        $storedPath  = $file->store('decisions/scans/' . now()->format('Y/m'), 'local');
        $absolutePath = Storage::disk('local')->path($storedPath);

        Document::query()->create([
            'documentable_type' => $decision->getMorphClass(),
            'documentable_id'   => $decision->getKey(),
            'title'             => 'Version scannée v' . $nextVersion . ' — ' . $decision->code,
            'reference'         => $decision->code,
            'classification'    => 'internal',
            'status'            => 'active',
            'version'           => $nextVersion,
            'original_name'     => $file->getClientOriginalName(),
            'storage_path'      => $storedPath,
            'mime_type'         => $file->getClientMimeType(),
            'size_bytes'        => $file->getSize(),
            'checksum_sha256'   => hash_file('sha256', $absolutePath),
            'description'       => 'Document scanné de la décision ' . $decision->code,
            'uploaded_by'       => $userId,
            'validated_by'      => $userId,
            'validated_at'      => now(),
        ]);
    }

    private function formData(): array
    {
        return [
            'sessions'     => CommunitySession::query()->orderByDesc('date_start')->get(),
            'types'        => DecisionType::query()->orderBy('name')->get(),
            'categories'   => DecisionCategory::query()->orderBy('name')->get(),
            'domains'      => Domain::query()->orderBy('name')->get(),
            'institutions' => Institution::query()->orderBy('name')->get(),
        ];
    }
}
