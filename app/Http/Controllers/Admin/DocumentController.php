<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDocumentRequest;
use App\Http\Requests\Admin\UpdateDocumentRequest;
use App\Models\ActionPlan;
use App\Models\CommunitySession;
use App\Models\Decision;
use App\Models\Document;
use App\Models\OperationalUpdate;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Document::class);

        $documents = Document::query()
            ->with(['documentable', 'uploader'])
            ->latest()
            ->paginate(20);

        return view('admin.documents.index', compact('documents'));
    }

    public function create(): View
    {
        Gate::authorize('create', Document::class);

        return view('admin.documents.create', $this->formData());
    }

    public function store(StoreDocumentRequest $request): RedirectResponse
    {
        Gate::authorize('create', Document::class);

        $validated = $request->validated();
        $documentable = $this->resolveDocumentable($validated['documentable_type'], (int) $validated['documentable_id']);
        $file = $request->file('file');
        $storedPath = $file->store('documents/'.now()->format('Y/m'), 'local');
        $absolutePath = Storage::disk('local')->path($storedPath);

        Document::query()->create([
            'documentable_type' => $documentable->getMorphClass(),
            'documentable_id' => $documentable->getKey(),
            'title' => (string) $validated['title'],
            'reference' => $validated['reference'] ?? null,
            'classification' => (string) $validated['classification'],
            'status' => (string) $validated['status'],
            'version' => (int) $validated['version'],
            'original_name' => (string) $file->getClientOriginalName(),
            'storage_path' => $storedPath,
            'mime_type' => (string) $file->getClientMimeType(),
            'size_bytes' => (int) $file->getSize(),
            'checksum_sha256' => hash_file('sha256', $absolutePath),
            'description' => $validated['description'] ?? null,
            'uploaded_by' => $request->user()->id,
            'validated_by' => $this->resolvedValidatorId((string) $validated['status'], $request->user()->id),
            'validated_at' => $this->resolvedValidatedAt((string) $validated['status']),
        ]);

        return redirect()->route('admin.documents.index')->with('status', 'Document enregistre.');
    }

    public function edit(Document $document): View
    {
        Gate::authorize('update', $document);

        $data = $this->formData();
        $data['document'] = $document;

        return view('admin.documents.edit', $data);
    }

    public function update(UpdateDocumentRequest $request, Document $document): RedirectResponse
    {
        Gate::authorize('update', $document);

        $validated = $request->validated();
        $documentable = $this->resolveDocumentable($validated['documentable_type'], (int) $validated['documentable_id']);

        $payload = [
            'documentable_type' => $documentable->getMorphClass(),
            'documentable_id' => $documentable->getKey(),
            'title' => (string) $validated['title'],
            'reference' => $validated['reference'] ?? null,
            'classification' => (string) $validated['classification'],
            'status' => (string) $validated['status'],
            'version' => (int) $validated['version'],
            'description' => $validated['description'] ?? null,
            'validated_by' => $this->resolvedValidatorId((string) $validated['status'], $request->user()->id),
            'validated_at' => $this->resolvedValidatedAt((string) $validated['status']),
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $storedPath = $file->store('documents/'.now()->format('Y/m'), 'local');
            $absolutePath = Storage::disk('local')->path($storedPath);

            $payload = [
                ...$payload,
                'original_name' => (string) $file->getClientOriginalName(),
                'storage_path' => $storedPath,
                'mime_type' => (string) $file->getClientMimeType(),
                'size_bytes' => (int) $file->getSize(),
                'checksum_sha256' => hash_file('sha256', $absolutePath),
            ];
        }

        $document->update($payload);

        return redirect()->route('admin.documents.index')->with('status', 'Document mis a jour.');
    }

    public function destroy(Document $document): RedirectResponse
    {
        Gate::authorize('delete', $document);

        $document->delete();

        return redirect()->route('admin.documents.index')->with('status', 'Document supprime.');
    }

    public function download(Document $document): StreamedResponse
    {
        Gate::authorize('download', $document);

        abort_unless(Storage::disk('local')->exists($document->storage_path), 404);

        return Storage::disk('local')->download($document->storage_path, $document->original_name);
    }

    private function resolveDocumentable(string $type, int $id): Model
    {
        $class = $this->documentableMap()[$type];

        /** @var Model $model */
        $model = $class::query()->findOrFail($id);

        return $model;
    }

    private function documentableMap(): array
    {
        return [
            'decision' => Decision::class,
            'operational_update' => OperationalUpdate::class,
            'session' => CommunitySession::class,
            'action_plan' => ActionPlan::class,
        ];
    }

    private function formData(): array
    {
        return [
            'documentables' => [
                'decision' => Decision::query()->orderByDesc('id')->get(),
                'operational_update' => OperationalUpdate::query()->orderByDesc('id')->get(),
                'session' => CommunitySession::query()->orderByDesc('id')->get(),
                'action_plan' => ActionPlan::query()->orderByDesc('id')->get(),
            ],
            'classifications' => ['public', 'internal', 'confidential', 'secret'],
            'statuses' => ['draft', 'active', 'archived', 'rejected'],
        ];
    }

    private function resolvedValidatorId(string $status, int $userId): ?int
    {
        return in_array($status, ['active', 'archived'], true) ? $userId : null;
    }

    private function resolvedValidatedAt(string $status): ?string
    {
        return in_array($status, ['active', 'archived'], true) ? now()->toDateTimeString() : null;
    }
}
