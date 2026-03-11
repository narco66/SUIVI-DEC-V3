<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Direction;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DirectionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:reference.manage');
    }

    public function index(): View
    {
        $directions = Direction::query()->with(['department', 'director'])->latest()->paginate(15);

        return view('admin.referential.directions.index', compact('directions'));
    }

    public function create(): View
    {
        $departments = Department::query()->orderBy('name')->get();
        $users = User::query()->orderBy('name')->get();

        return view('admin.referential.directions.create', compact('departments', 'users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:30', 'unique:directions,code'],
            'director_id' => ['nullable', 'exists:users,id'],
        ]);

        Direction::query()->create($validated);

        return redirect()->route('admin.directions.index')->with('status', 'Direction creee.');
    }

    public function edit(Direction $direction): View
    {
        $departments = Department::query()->orderBy('name')->get();
        $users = User::query()->orderBy('name')->get();

        return view('admin.referential.directions.edit', compact('direction', 'departments', 'users'));
    }

    public function update(Request $request, Direction $direction): RedirectResponse
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:30', 'unique:directions,code,'.$direction->id],
            'director_id' => ['nullable', 'exists:users,id'],
        ]);

        $direction->update($validated);

        return redirect()->route('admin.directions.index')->with('status', 'Direction mise a jour.');
    }

    public function destroy(Direction $direction): RedirectResponse
    {
        $direction->delete();

        return redirect()->route('admin.directions.index')->with('status', 'Direction supprimee.');
    }
}
