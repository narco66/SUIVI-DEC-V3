<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:reference.manage');
    }

    public function index(): View
    {
        $departments = Department::query()->with(['institution', 'commissaire'])->latest()->paginate(15);

        return view('admin.referential.departments.index', compact('departments'));
    }

    public function create(): View
    {
        $institutions = Institution::query()->orderBy('name')->get();
        $users = User::query()->orderBy('name')->get();

        return view('admin.referential.departments.create', compact('institutions', 'users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'institution_id' => ['required', 'exists:institutions,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:30', 'unique:departments,code'],
            'type' => ['nullable', 'string', 'max:255'],
            'commissaire_id' => ['nullable', 'exists:users,id'],
        ]);

        Department::query()->create($validated);

        return redirect()->route('admin.departments.index')->with('status', 'Departement cree.');
    }

    public function edit(Department $department): View
    {
        $institutions = Institution::query()->orderBy('name')->get();
        $users = User::query()->orderBy('name')->get();

        return view('admin.referential.departments.edit', compact('department', 'institutions', 'users'));
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $validated = $request->validate([
            'institution_id' => ['required', 'exists:institutions,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:30', 'unique:departments,code,'.$department->id],
            'type' => ['nullable', 'string', 'max:255'],
            'commissaire_id' => ['nullable', 'exists:users,id'],
        ]);

        $department->update($validated);

        return redirect()->route('admin.departments.index')->with('status', 'Departement mis a jour.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $department->delete();

        return redirect()->route('admin.departments.index')->with('status', 'Departement supprime.');
    }
}
