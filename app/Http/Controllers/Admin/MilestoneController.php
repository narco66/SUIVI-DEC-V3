<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Milestone;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MilestoneController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:planning.manage');
    }

    public function index(): View
    {
        $milestones = Milestone::query()->with('activity')->latest()->paginate(15);

        return view('admin.planning.milestones.index', compact('milestones'));
    }

    public function create(): View
    {
        $activities = Activity::query()->orderBy('title')->get();

        return view('admin.planning.milestones.create', compact('activities'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'activity_id' => ['required', 'exists:activities,id'],
            'title' => ['required', 'string', 'max:255'],
            'expected_date' => ['nullable', 'date'],
            'achieved_date' => ['nullable', 'date'],
            'status' => ['required', 'in:pending,achieved,late,cancelled'],
        ]);

        Milestone::query()->create($validated);

        return redirect()->route('admin.milestones.index')->with('status', 'Jalon cree.');
    }

    public function edit(Milestone $milestone): View
    {
        $activities = Activity::query()->orderBy('title')->get();

        return view('admin.planning.milestones.edit', compact('milestone', 'activities'));
    }

    public function update(Request $request, Milestone $milestone): RedirectResponse
    {
        $validated = $request->validate([
            'activity_id' => ['required', 'exists:activities,id'],
            'title' => ['required', 'string', 'max:255'],
            'expected_date' => ['nullable', 'date'],
            'achieved_date' => ['nullable', 'date'],
            'status' => ['required', 'in:pending,achieved,late,cancelled'],
        ]);

        $milestone->update($validated);

        return redirect()->route('admin.milestones.index')->with('status', 'Jalon mis a jour.');
    }

    public function destroy(Milestone $milestone): RedirectResponse
    {
        $milestone->delete();

        return redirect()->route('admin.milestones.index')->with('status', 'Jalon supprime.');
    }
}
