<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlanAction;
use App\Models\StrategicAxis;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PlanActionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:planning.manage');
    }

    public function index(): View
    {
        $actions = PlanAction::query()->with('axis')->latest()->paginate(15);

        return view('admin.planning.actions.index', compact('actions'));
    }

    public function create(): View
    {
        $axes = StrategicAxis::query()->orderBy('title')->get();

        return view('admin.planning.actions.create', compact('axes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'axis_id' => ['required', 'exists:strategic_axes,id'],
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:actions,code'],
            'description' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'priority' => ['required', 'integer', 'between:1,4'],
            'status' => ['required', 'in:draft,active,completed,blocked,cancelled'],
            'progress_rate' => ['nullable', 'numeric', 'between:0,100'],
        ]);

        $validated['progress_rate'] = (float) ($validated['progress_rate'] ?? 0);

        PlanAction::query()->create($validated);

        return redirect()->route('admin.plan-actions.index')->with('status', 'Action planifiee creee.');
    }

    public function edit(PlanAction $planAction): View
    {
        $axes = StrategicAxis::query()->orderBy('title')->get();

        return view('admin.planning.actions.edit', compact('planAction', 'axes'));
    }

    public function update(Request $request, PlanAction $planAction): RedirectResponse
    {
        $validated = $request->validate([
            'axis_id' => ['required', 'exists:strategic_axes,id'],
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:actions,code,'.$planAction->id],
            'description' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'priority' => ['required', 'integer', 'between:1,4'],
            'status' => ['required', 'in:draft,active,completed,blocked,cancelled'],
            'progress_rate' => ['nullable', 'numeric', 'between:0,100'],
        ]);

        $validated['progress_rate'] = (float) ($validated['progress_rate'] ?? 0);

        $planAction->update($validated);

        return redirect()->route('admin.plan-actions.index')->with('status', 'Action planifiee mise a jour.');
    }

    public function destroy(PlanAction $planAction): RedirectResponse
    {
        $planAction->delete();

        return redirect()->route('admin.plan-actions.index')->with('status', 'Action planifiee supprimee.');
    }
}
