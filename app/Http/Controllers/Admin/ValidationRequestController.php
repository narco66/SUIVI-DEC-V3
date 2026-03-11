<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AuditAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreValidationRequest;
use App\Http\Requests\Admin\UpdateValidationRequest;
use App\Http\Requests\Admin\ValidationActionRequest;
use App\Models\Decision;
use App\Models\OperationalUpdate;
use App\Models\User;
use App\Models\ValidationAction;
use App\Models\ValidationRequest;
use App\Models\ValidationStep;
use App\Models\ValidationWorkflow;
use App\Notifications\ValidationWorkflowNotification;
use App\Services\Audit\AuditLogger;
use App\Services\Notifications\NotificationDispatcher;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ValidationRequestController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', ValidationRequest::class);

        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'preset' => ['nullable', 'in:submitted,my-pending'],
            'status' => ['nullable', 'in:draft,submitted,approved,rejected'],
            'workflow_id' => ['nullable', 'integer', 'exists:validation_workflows,id'],
            'requested_by' => ['nullable', 'integer', 'exists:users,id'],
            'target_type' => ['nullable', 'in:decision,operational_update'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $query = ValidationRequest::query()
            ->with(['workflow', 'requester', 'validatable', 'actions.actor', 'actions.step'])
            ->latest();

        if (($validated['preset'] ?? null) === 'submitted') {
            $query->where('status', 'submitted');
        }

        if (($validated['preset'] ?? null) === 'my-pending') {
            $this->applyMyPendingScope($query, $request->user());
        }

        if (! empty($validated['q'])) {
            $search = trim((string) $validated['q']);

            $query->where(function ($builder) use ($search): void {
                $builder
                    ->where('id', $search)
                    ->orWhere('justification', 'like', "%{$search}%")
                    ->orWhere('final_comment', 'like', "%{$search}%")
                    ->orWhereHas('requester', fn ($q) => $q->where('name', 'like', "%{$search}%"));
            });
        }

        if (! empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        if (! empty($validated['workflow_id'])) {
            $query->where('workflow_id', (int) $validated['workflow_id']);
        }

        if (! empty($validated['requested_by'])) {
            $query->where('requested_by', (int) $validated['requested_by']);
        }

        if (! empty($validated['target_type'])) {
            $query->where('validatable_type', $this->validatableMap()[$validated['target_type']]);
        }

        if (! empty($validated['date_from'])) {
            $query->whereDate('created_at', '>=', $validated['date_from']);
        }

        if (! empty($validated['date_to'])) {
            $query->whereDate('created_at', '<=', $validated['date_to']);
        }

        $kpis = [
            'total' => (clone $query)->count(),
            'submitted' => (clone $query)->where('status', 'submitted')->count(),
            'my_pending' => $this->countMyPendingForUser((clone $query), $request->user()),
        ];

        $validations = $query->paginate(20)->withQueryString();
        $filters = $request->only([
            'q',
            'preset',
            'status',
            'workflow_id',
            'requested_by',
            'target_type',
            'date_from',
            'date_to',
        ]);
        $workflows = ValidationWorkflow::query()->orderBy('name')->get(['id', 'name']);
        $requesters = User::query()
            ->whereIn('id', ValidationRequest::query()->select('requested_by')->whereNotNull('requested_by'))
            ->orderBy('name')
            ->get(['id', 'name']);
        $statusOptions = [
            'draft' => 'Brouillon',
            'submitted' => 'Soumise',
            'approved' => 'Approuvee',
            'rejected' => 'Rejetee',
        ];
        $targetTypeOptions = [
            'decision' => 'Decision',
            'operational_update' => 'Mise a jour operationnelle',
        ];

        return view('admin.validations.index', compact(
            'validations',
            'filters',
            'workflows',
            'requesters',
            'statusOptions',
            'targetTypeOptions',
            'kpis',
        ));
    }

    private function countMyPendingForUser(Builder $query, User $user): int
    {
        $this->applyMyPendingScope($query, $user);

        return $query->count();
    }

    private function applyMyPendingScope(Builder $query, User $user): void
    {
        $roleNames = $user->getRoleNames()->values()->all();

        if (! $user->can('validation.approve')) {
            $query->whereRaw('1 = 0');

            return;
        }

        $query->where('status', 'submitted')
            ->whereNotNull('current_level')
            ->whereHas('workflow.steps', function (Builder $stepQuery) use ($roleNames): void {
                $stepQuery->whereColumn('validation_steps.level', 'validation_requests.current_level')
                    ->where(function (Builder $roleQuery) use ($roleNames): void {
                        $roleQuery->whereNull('validation_steps.role_name');
                        if (! empty($roleNames)) {
                            $roleQuery->orWhereIn('validation_steps.role_name', $roleNames);
                        }
                    });
            });
    }

    public function create(): View
    {
        Gate::authorize('create', ValidationRequest::class);

        return view('admin.validations.create', $this->formData());
    }

    public function store(StoreValidationRequest $request): RedirectResponse
    {
        Gate::authorize('create', ValidationRequest::class);

        $validated = $request->validated();
        $validatable = $this->resolveValidatable($validated['validatable_type'], (int) $validated['validatable_id']);

        ValidationRequest::query()->create([
            'workflow_id' => (int) $validated['workflow_id'],
            'validatable_type' => $validatable->getMorphClass(),
            'validatable_id' => $validatable->getKey(),
            'requested_by' => $request->user()->id,
            'status' => 'draft',
            'justification' => $validated['justification'] ?? null,
        ]);

        return redirect()->route('admin.validations.index')->with('status', 'Demande de validation creee.');
    }

    public function edit(ValidationRequest $validation): View
    {
        Gate::authorize('update', $validation);

        $data = $this->formData();
        $data['validation'] = $validation;

        return view('admin.validations.edit', $data);
    }

    public function update(UpdateValidationRequest $request, ValidationRequest $validation): RedirectResponse
    {
        Gate::authorize('update', $validation);

        $validated = $request->validated();
        $validatable = $this->resolveValidatable($validated['validatable_type'], (int) $validated['validatable_id']);

        $validation->update([
            'workflow_id' => (int) $validated['workflow_id'],
            'validatable_type' => $validatable->getMorphClass(),
            'validatable_id' => $validatable->getKey(),
            'justification' => $validated['justification'] ?? null,
        ]);

        return redirect()->route('admin.validations.index')->with('status', 'Demande de validation mise a jour.');
    }

    public function destroy(ValidationRequest $validation): RedirectResponse
    {
        Gate::authorize('delete', $validation);

        $validation->delete();

        return redirect()->route('admin.validations.index')->with('status', 'Demande de validation supprimee.');
    }

    public function submit(ValidationRequest $validation): RedirectResponse
    {
        Gate::authorize('submit', $validation);

        $firstStep = $validation->workflow->steps()->orderBy('level')->first();
        if (! $firstStep) {
            return redirect()->route('admin.validations.index')->withErrors('Circuit sans etape de validation.');
        }

        DB::transaction(function () use ($validation, $firstStep): void {
            $validation->update([
                'status' => 'submitted',
                'submitted_at' => now(),
                'current_level' => $firstStep->level,
            ]);

            ValidationAction::query()->create([
                'validation_request_id' => $validation->id,
                'validation_step_id' => null,
                'acted_by' => auth()->id(),
                'action' => 'submitted',
                'acted_at' => now(),
            ]);
        });

        $validation->refresh();
        $this->notifyStepApprovers($validation, 'validation_submitted');

        return redirect()->route('admin.validations.index')->with('status', 'Demande soumise au circuit de validation.');
    }

    public function approve(ValidationActionRequest $request, ValidationRequest $validation): RedirectResponse
    {
        Gate::authorize('approve', $validation);

        $step = $validation->currentStep();
        if (! $step) {
            return redirect()->route('admin.validations.index')->withErrors('Etape de validation introuvable.');
        }

        $alreadyActed = ValidationAction::query()
            ->where('validation_request_id', $validation->id)
            ->where('validation_step_id', $step->id)
            ->where('acted_by', $request->user()->id)
            ->where('action', 'approved')
            ->exists();

        if ($alreadyActed) {
            return redirect()->route('admin.validations.index')->withErrors('Vous avez deja valide cette etape.');
        }

        DB::transaction(function () use ($request, $validation, $step): void {
            ValidationAction::query()->create([
                'validation_request_id' => $validation->id,
                'validation_step_id' => $step->id,
                'acted_by' => $request->user()->id,
                'action' => 'approved',
                'comment' => $request->validated()['comment'] ?? null,
                'acted_at' => now(),
            ]);

            $approvalCount = ValidationAction::query()
                ->where('validation_request_id', $validation->id)
                ->where('validation_step_id', $step->id)
                ->where('action', 'approved')
                ->count();

            if ($approvalCount < $step->min_approvals) {
                return;
            }

            $nextStep = $validation->workflow->steps()
                ->where('level', '>', $step->level)
                ->orderBy('level')
                ->first();

            if ($nextStep) {
                $validation->update(['current_level' => $nextStep->level]);
                return;
            }

            $validation->update([
                'status' => 'approved',
                'current_level' => null,
                'closed_at' => now(),
                'final_comment' => $request->validated()['comment'] ?? $validation->final_comment,
            ]);

            $this->syncValidatableAfterValidation($validation, true, $request->user()->id, $request->validated()['comment'] ?? null);
            app(AuditLogger::class)->log(AuditAction::VALIDATED, $validation);
        });

        $validation->refresh();
        if ($validation->status === 'submitted') {
            $this->notifyStepApprovers($validation, 'validation_submitted');
        }

        if ($validation->status === 'approved') {
            $this->notifyRequester($validation, 'validation_final');
        }

        return redirect()->route('admin.validations.index')->with('status', 'Validation approuvee.');
    }

    public function reject(ValidationActionRequest $request, ValidationRequest $validation): RedirectResponse
    {
        Gate::authorize('reject', $validation);

        $step = $validation->currentStep();
        if (! $step) {
            return redirect()->route('admin.validations.index')->withErrors('Etape de validation introuvable.');
        }

        DB::transaction(function () use ($request, $validation, $step): void {
            ValidationAction::query()->create([
                'validation_request_id' => $validation->id,
                'validation_step_id' => $step->id,
                'acted_by' => $request->user()->id,
                'action' => 'rejected',
                'comment' => $request->validated()['comment'] ?? null,
                'acted_at' => now(),
            ]);

            $validation->update([
                'status' => 'rejected',
                'current_level' => null,
                'closed_at' => now(),
                'final_comment' => $request->validated()['comment'] ?? null,
            ]);

            $this->syncValidatableAfterValidation($validation, false, $request->user()->id, $request->validated()['comment'] ?? null);
        });

        $validation->refresh();
        $this->notifyRequester($validation, 'validation_final');

        return redirect()->route('admin.validations.index')->with('status', 'Validation rejetee.');
    }

    private function resolveValidatable(string $type, int $id): Model
    {
        $class = $this->validatableMap()[$type];

        /** @var Model $model */
        $model = $class::query()->findOrFail($id);

        return $model;
    }

    private function validatableMap(): array
    {
        return [
            'decision' => Decision::class,
            'operational_update' => OperationalUpdate::class,
        ];
    }

    private function formData(): array
    {
        return [
            'workflows' => ValidationWorkflow::query()->where('is_active', true)->orderBy('name')->get(),
            'validatables' => [
                'decision' => Decision::query()->orderByDesc('id')->get(),
                'operational_update' => OperationalUpdate::query()->orderByDesc('id')->get(),
            ],
        ];
    }

    private function notifyStepApprovers(ValidationRequest $validation, string $eventType): void
    {
        $step = $validation->currentStep();
        if (! $step || ! $step->role_name) {
            return;
        }

        $approvers = User::role($step->role_name)->get();
        app(NotificationDispatcher::class)->notifyUsers($approvers, $eventType, function (array $channels) use ($validation, $eventType) {
            return new ValidationWorkflowNotification($validation, $eventType, $channels);
        });
    }

    private function notifyRequester(ValidationRequest $validation, string $eventType): void
    {
        $requester = $validation->requester;
        if (! $requester) {
            return;
        }

        app(NotificationDispatcher::class)->notifyUsers(collect([$requester]), $eventType, function (array $channels) use ($validation, $eventType) {
            return new ValidationWorkflowNotification($validation, $eventType, $channels);
        });
    }

    private function syncValidatableAfterValidation(ValidationRequest $validation, bool $approved, int $userId, ?string $comment): void
    {
        $validatable = $validation->validatable;
        if (! $validatable) {
            return;
        }

        if ($validatable instanceof Decision) {
            $validatable->update([
                'status' => $approved ? 'validated' : 'in_progress',
            ]);

            return;
        }

        if ($validatable instanceof OperationalUpdate) {
            $validatable->update([
                'validation_state' => $approved ? 'approved' : 'rejected',
                'validated_by' => $userId,
                'validated_at' => now(),
                'validation_comment' => $comment,
            ]);
        }
    }
}
