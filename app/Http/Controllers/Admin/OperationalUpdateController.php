<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOperationalUpdateRequest;
use App\Http\Requests\UpdateOperationalUpdateRequest;
use App\Jobs\DispatchOperationalUpdateAlertJob;
use App\Models\Activity;
use App\Models\ActorAssignment;
use App\Models\Deliverable;
use App\Models\OperationalUpdate;
use App\Models\PlanAction;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;

class OperationalUpdateController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:operational.manage');
    }

    public function index(): View
    {
        $updates = OperationalUpdate::query()
            ->with(['trackable', 'assignment', 'reporter'])
            ->latest('report_date')
            ->latest()
            ->paginate(20);

        return view('admin.operational-updates.index', compact('updates'));
    }

    public function create(): View
    {
        return view('admin.operational-updates.create', $this->formData());
    }

    public function store(StoreOperationalUpdateRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $trackable = $this->resolveTrackable($validated['trackable_type'], (int) $validated['trackable_id']);
        $validationState = $validated['validation_state'] ?? 'draft';

        $update = OperationalUpdate::query()->create([
            'trackable_type' => $trackable->getMorphClass(),
            'trackable_id' => $trackable->getKey(),
            'actor_assignment_id' => ($validated['actor_assignment_id'] ?? null) ?: null,
            'reported_by' => $request->user()->id,
            'report_date' => $validated['report_date'],
            'status' => (string) $validated['status'],
            'progress_rate' => (float) $validated['progress_rate'],
            'validation_state' => $validationState,
            'achievements' => $validated['achievements'] ?? null,
            'blockers' => $validated['blockers'] ?? null,
            'risks' => $validated['risks'] ?? null,
            'corrective_actions' => $validated['corrective_actions'] ?? null,
            'next_step' => $validated['next_step'] ?? null,
            'next_due_date' => ($validated['next_due_date'] ?? null) ?: null,
            'evidence' => $validated['evidence'] ?? null,
            'validation_comment' => $validated['validation_comment'] ?? null,
            'validated_by' => $this->validatedBy($validationState, $request->user()->id),
            'validated_at' => $this->validatedAt($validationState),
        ]);

        $this->dispatchAlertIfCritical($update);

        return redirect()->route('admin.operational-updates.index')->with('status', 'Suivi operationnel enregistre.');
    }

    public function edit(OperationalUpdate $operationalUpdate): View
    {
        $data = $this->formData();
        $data['operationalUpdate'] = $operationalUpdate;

        return view('admin.operational-updates.edit', $data);
    }

    public function update(UpdateOperationalUpdateRequest $request, OperationalUpdate $operationalUpdate): RedirectResponse
    {
        $validated = $request->validated();
        $trackable = $this->resolveTrackable($validated['trackable_type'], (int) $validated['trackable_id']);
        $validationState = $validated['validation_state'] ?? $operationalUpdate->validation_state;

        $operationalUpdate->update([
            'trackable_type' => $trackable->getMorphClass(),
            'trackable_id' => $trackable->getKey(),
            'actor_assignment_id' => ($validated['actor_assignment_id'] ?? null) ?: null,
            'report_date' => $validated['report_date'],
            'status' => (string) $validated['status'],
            'progress_rate' => (float) $validated['progress_rate'],
            'validation_state' => $validationState,
            'achievements' => $validated['achievements'] ?? null,
            'blockers' => $validated['blockers'] ?? null,
            'risks' => $validated['risks'] ?? null,
            'corrective_actions' => $validated['corrective_actions'] ?? null,
            'next_step' => $validated['next_step'] ?? null,
            'next_due_date' => ($validated['next_due_date'] ?? null) ?: null,
            'evidence' => $validated['evidence'] ?? null,
            'validation_comment' => $validated['validation_comment'] ?? null,
            'validated_by' => $this->validatedBy($validationState, $request->user()->id),
            'validated_at' => $this->validatedAt($validationState),
        ]);

        $this->dispatchAlertIfCritical($operationalUpdate);

        return redirect()->route('admin.operational-updates.index')->with('status', 'Suivi operationnel mis a jour.');
    }

    public function destroy(OperationalUpdate $operationalUpdate): RedirectResponse
    {
        $operationalUpdate->delete();

        return redirect()->route('admin.operational-updates.index')->with('status', 'Suivi operationnel supprime.');
    }

    private function resolveTrackable(string $trackableType, int $trackableId): Model
    {
        $class = $this->trackableMap()[$trackableType];

        /** @var Model $model */
        $model = $class::query()->findOrFail($trackableId);

        return $model;
    }

    private function trackableMap(): array
    {
        return [
            'action' => PlanAction::class,
            'activity' => Activity::class,
            'deliverable' => Deliverable::class,
        ];
    }

    private function validatedBy(string $validationState, int $userId): ?int
    {
        return in_array($validationState, ['approved', 'rejected'], true) ? $userId : null;
    }

    private function validatedAt(string $validationState): ?string
    {
        return in_array($validationState, ['approved', 'rejected'], true) ? now()->toDateTimeString() : null;
    }

    private function formData(): array
    {
        return [
            'trackables' => [
                'action' => PlanAction::query()->orderBy('code')->get(),
                'activity' => Activity::query()->orderBy('code')->get(),
                'deliverable' => Deliverable::query()->orderBy('title')->get(),
            ],
            'assignments' => ActorAssignment::query()->latest()->get(),
            'statuses' => ['not_started', 'in_progress', 'at_risk', 'blocked', 'completed', 'cancelled'],
            'validationStates' => ['draft', 'submitted', 'approved', 'rejected'],
        ];
    }

    private function dispatchAlertIfCritical(OperationalUpdate $operationalUpdate): void
    {
        if (in_array($operationalUpdate->status, ['at_risk', 'blocked'], true)) {
            DispatchOperationalUpdateAlertJob::dispatch($operationalUpdate->id);
        }
    }
}
