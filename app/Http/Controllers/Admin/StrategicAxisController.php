<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActionPlan;
use App\Models\StrategicAxis;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StrategicAxisController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:planning.manage');
    }

    public function index(): View
    {
        $axes = StrategicAxis::query()->with('actionPlan')->latest()->paginate(15);

        return view('admin.planning.axes.index', compact('axes'));
    }

    public function create(): View
    {
        $actionPlans = ActionPlan::query()->orderBy('title')->get();

        return view('admin.planning.axes.create', compact('actionPlans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action_plan_id' => ['required', 'exists:action_plans,id'],
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:strategic_axes,code'],
            'order' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
        ]);

        StrategicAxis::query()->create($validated);

        return redirect()->route('admin.axes.index')->with('status', 'Axe strategique cree.');
    }

    public function edit(StrategicAxis $axis): View
    {
        $actionPlans = ActionPlan::query()->orderBy('title')->get();

        return view('admin.planning.axes.edit', compact('axis', 'actionPlans'));
    }

    public function update(Request $request, StrategicAxis $axis): RedirectResponse
    {
        $validated = $request->validate([
            'action_plan_id' => ['required', 'exists:action_plans,id'],
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:strategic_axes,code,'.$axis->id],
            'order' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
        ]);

        $axis->update($validated);

        return redirect()->route('admin.axes.index')->with('status', 'Axe strategique mis a jour.');
    }

    public function destroy(StrategicAxis $axis): RedirectResponse
    {
        $axis->delete();

        return redirect()->route('admin.axes.index')->with('status', 'Axe strategique supprime.');
    }
}
