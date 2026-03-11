<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Deliverable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DeliverableController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:planning.manage');
    }

    public function index(): View
    {
        $deliverables = Deliverable::query()->with('activity')->latest()->paginate(15);

        return view('admin.planning.deliverables.index', compact('deliverables'));
    }

    public function create(): View
    {
        $activities = Activity::query()->orderBy('title')->get();

        return view('admin.planning.deliverables.create', compact('activities'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'activity_id' => ['required', 'exists:activities,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'expected_date' => ['nullable', 'date'],
            'status' => ['required', 'in:pending,submitted,validated,rejected'],
        ]);

        Deliverable::query()->create($validated);

        return redirect()->route('admin.deliverables.index')->with('status', 'Livrable cree.');
    }

    public function edit(Deliverable $deliverable): View
    {
        $activities = Activity::query()->orderBy('title')->get();

        return view('admin.planning.deliverables.edit', compact('deliverable', 'activities'));
    }

    public function update(Request $request, Deliverable $deliverable): RedirectResponse
    {
        $validated = $request->validate([
            'activity_id' => ['required', 'exists:activities,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'expected_date' => ['nullable', 'date'],
            'status' => ['required', 'in:pending,submitted,validated,rejected'],
        ]);

        $deliverable->update($validated);

        return redirect()->route('admin.deliverables.index')->with('status', 'Livrable mis a jour.');
    }

    public function destroy(Deliverable $deliverable): RedirectResponse
    {
        $deliverable->delete();

        return redirect()->route('admin.deliverables.index')->with('status', 'Livrable supprime.');
    }
}
