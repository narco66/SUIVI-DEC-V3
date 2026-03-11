<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActorAssignment;
use App\Models\CommunitySession;
use App\Models\Country;
use App\Models\Decision;
use App\Models\Institution;
use App\Models\PlanAction;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ActorAssignmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:assignment.manage');
    }

    public function index(): View
    {
        $assignments = ActorAssignment::query()
            ->with(['user', 'institution', 'country', 'assignable'])
            ->latest()
            ->paginate(20);

        return view('admin.assignments.index', compact('assignments'));
    }

    public function create(): View
    {
        return view('admin.assignments.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $assignable = $this->resolveAssignable($validated['entity_type'], (int) $validated['entity_id']);

        ActorAssignment::query()->create([
            'assignable_type' => $assignable->getMorphClass(),
            'assignable_id' => $assignable->getKey(),
            'user_id' => (int) $validated['user_id'],
            'institution_id' => ($validated['institution_id'] ?? null) ?: null,
            'country_id' => ($validated['country_id'] ?? null) ?: null,
            'type' => (string) $validated['type'],
            'start_date' => ($validated['start_date'] ?? null) ?: null,
            'end_date' => ($validated['end_date'] ?? null) ?: null,
            'notes' => ($validated['notes'] ?? null) ?: null,
            'created_by' => $request->user()?->id,
        ]);

        return redirect()->route('admin.assignments.index')->with('status', 'Affectation creee.');
    }

    public function edit(ActorAssignment $assignment): View
    {
        $data = $this->formData();
        $data['assignment'] = $assignment;

        return view('admin.assignments.edit', $data);
    }

    public function update(Request $request, ActorAssignment $assignment): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $assignable = $this->resolveAssignable($validated['entity_type'], (int) $validated['entity_id']);

        $assignment->update([
            'assignable_type' => $assignable->getMorphClass(),
            'assignable_id' => $assignable->getKey(),
            'user_id' => (int) $validated['user_id'],
            'institution_id' => ($validated['institution_id'] ?? null) ?: null,
            'country_id' => ($validated['country_id'] ?? null) ?: null,
            'type' => (string) $validated['type'],
            'start_date' => ($validated['start_date'] ?? null) ?: null,
            'end_date' => ($validated['end_date'] ?? null) ?: null,
            'notes' => ($validated['notes'] ?? null) ?: null,
        ]);

        return redirect()->route('admin.assignments.index')->with('status', 'Affectation mise a jour.');
    }

    public function destroy(ActorAssignment $assignment): RedirectResponse
    {
        $assignment->delete();

        return redirect()->route('admin.assignments.index')->with('status', 'Affectation supprimee.');
    }

    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'entity_type' => ['required', Rule::in(array_keys($this->entityMap()))],
            'entity_id' => ['required', 'integer', 'min:1'],
            'user_id' => ['required', 'exists:users,id'],
            'institution_id' => ['nullable', 'exists:institutions,id'],
            'country_id' => ['nullable', 'exists:countries,id'],
            'type' => ['required', Rule::in(['pilot', 'owner', 'contributor', 'validator', 'observer'])],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string'],
        ]);
    }

    private function resolveAssignable(string $entityType, int $entityId): Model
    {
        $class = $this->entityMap()[$entityType];

        /** @var Model $model */
        $model = $class::query()->findOrFail($entityId);

        return $model;
    }

    private function entityMap(): array
    {
        return [
            'session' => CommunitySession::class,
            'decision' => Decision::class,
            'action' => PlanAction::class,
            'activity' => Activity::class,
        ];
    }

    private function formData(): array
    {
        return [
            'users' => User::query()->orderBy('name')->get(),
            'institutions' => Institution::query()->orderBy('name')->get(),
            'countries' => Country::query()->orderBy('name')->get(),
            'entities' => [
                'session' => CommunitySession::query()->orderByDesc('id')->get(),
                'decision' => Decision::query()->orderByDesc('id')->get(),
                'action' => PlanAction::query()->orderByDesc('id')->get(),
                'activity' => Activity::query()->orderByDesc('id')->get(),
            ],
            'types' => ['pilot', 'owner', 'contributor', 'validator', 'observer'],
        ];
    }
}
