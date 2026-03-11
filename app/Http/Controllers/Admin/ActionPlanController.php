<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActionPlan;
use App\Models\Decision;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ActionPlanController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:planning.manage');
    }

    public function index(): View
    {
        $actionPlans = ActionPlan::query()->with('decision')->latest()->paginate(15);

        return view('admin.planning.action-plans.index', compact('actionPlans'));
    }

    public function create(): View
    {
        $decisions = Decision::query()->orderBy('code')->get();

        return view('admin.planning.action-plans.create', compact('decisions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'decision_id' => ['required', 'exists:decisions,id', 'unique:action_plans,decision_id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:draft,active,completed,cancelled'],
        ]);

        ActionPlan::query()->create($validated);

        return redirect()->route('admin.action-plans.index')->with('status', "Plan d'action cree.");
    }

    public function show(ActionPlan $actionPlan): View
    {
        $actionPlan->load([
            'decision',
            'axes' => fn($q) => $q->orderBy('order'),
            'axes.actions' => fn($q) => $q->orderBy('start_date')->orderBy('code'),
            'axes.actions.activities' => fn($q) => $q->orderBy('start_date')->orderBy('code'),
            'axes.actions.activities.milestones' => fn($q) => $q->orderBy('expected_date'),
            'axes.actions.activities.deliverables',
            'axes.actions.activities.direction',
        ]);

        // ── KPIs du plan ──
        $allActivities  = $actionPlan->axes->flatMap(fn($ax) => $ax->actions->flatMap(fn($a) => $a->activities));
        $allMilestones  = $allActivities->flatMap(fn($act) => $act->milestones);
        $allDeliverables = $allActivities->flatMap(fn($act) => $act->deliverables);

        $kpis = [
            'axes'         => $actionPlan->axes->count(),
            'actions'      => $actionPlan->axes->sum(fn($ax) => $ax->actions->count()),
            'activities'   => $allActivities->count(),
            'milestones'   => $allMilestones->count(),
            'deliverables' => $allDeliverables->count(),
            'progress'     => round($allActivities->avg('progress_rate') ?? 0, 1),
            'delayed'      => $allActivities->filter(
                fn($a) => $a->end_date && $a->end_date->isPast()
                    && ! in_array($a->status, ['completed', 'cancelled'])
            )->count(),
            'completed'    => $allActivities->where('status', 'completed')->count(),
        ];

        return view('admin.planning.action-plans.show', compact('actionPlan', 'kpis'));
    }

    public function edit(ActionPlan $actionPlan): View
    {
        $decisions = Decision::query()->orderBy('code')->get();

        return view('admin.planning.action-plans.edit', compact('actionPlan', 'decisions'));
    }

    public function update(Request $request, ActionPlan $actionPlan): RedirectResponse
    {
        $validated = $request->validate([
            'decision_id' => ['required', 'exists:decisions,id', 'unique:action_plans,decision_id,'.$actionPlan->id],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:draft,active,completed,cancelled'],
        ]);

        $actionPlan->update($validated);

        return redirect()->route('admin.action-plans.index')->with('status', "Plan d'action mis a jour.");
    }

    public function destroy(ActionPlan $actionPlan): RedirectResponse
    {
        $actionPlan->delete();

        return redirect()->route('admin.action-plans.index')->with('status', "Plan d'action supprime.");
    }
}
