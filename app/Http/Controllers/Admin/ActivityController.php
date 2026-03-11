<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Direction;
use App\Models\PlanAction;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:planning.manage');
    }

    public function index(): View
    {
        $activities = Activity::query()->with(['action', 'direction'])->latest()->paginate(15);

        return view('admin.planning.activities.index', compact('activities'));
    }

    public function create(): View
    {
        $actions = PlanAction::query()->orderBy('title')->get();
        $directions = Direction::query()->orderBy('name')->get();

        return view('admin.planning.activities.create', compact('actions', 'directions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action_id' => ['required', 'exists:actions,id'],
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:activities,code'],
            'description' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,active,completed,blocked,cancelled'],
            'progress_rate' => ['nullable', 'numeric', 'between:0,100'],
            'direction_id' => ['nullable', 'exists:directions,id'],
        ]);

        $validated['progress_rate'] = (float) ($validated['progress_rate'] ?? 0);

        Activity::query()->create($validated);

        return redirect()->route('admin.activities.index')->with('status', 'Activite creee.');
    }

    public function edit(Activity $activity): View
    {
        $actions = PlanAction::query()->orderBy('title')->get();
        $directions = Direction::query()->orderBy('name')->get();

        return view('admin.planning.activities.edit', compact('activity', 'actions', 'directions'));
    }

    public function update(Request $request, Activity $activity): RedirectResponse
    {
        $validated = $request->validate([
            'action_id' => ['required', 'exists:actions,id'],
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:activities,code,'.$activity->id],
            'description' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,active,completed,blocked,cancelled'],
            'progress_rate' => ['nullable', 'numeric', 'between:0,100'],
            'direction_id' => ['nullable', 'exists:directions,id'],
        ]);

        $validated['progress_rate'] = (float) ($validated['progress_rate'] ?? 0);

        $activity->update($validated);

        return redirect()->route('admin.activities.index')->with('status', 'Activite mise a jour.');
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        $activity->delete();

        return redirect()->route('admin.activities.index')->with('status', 'Activite supprimee.');
    }
}
