<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Institution;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InstitutionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:reference.manage');
    }

    public function index(): View
    {
        $institutions = Institution::query()->with('country')->latest()->paginate(15);

        return view('admin.referential.institutions.index', compact('institutions'));
    }

    public function create(): View
    {
        $countries = Country::query()->orderBy('name')->get();

        return view('admin.referential.institutions.create', compact('countries'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:30', 'unique:institutions,code'],
            'type' => ['nullable', 'string', 'max:255'],
            'country_id' => ['nullable', 'exists:countries,id'],
        ]);

        Institution::query()->create($validated);

        return redirect()->route('admin.institutions.index')->with('status', 'Institution creee.');
    }

    public function edit(Institution $institution): View
    {
        $countries = Country::query()->orderBy('name')->get();

        return view('admin.referential.institutions.edit', compact('institution', 'countries'));
    }

    public function update(Request $request, Institution $institution): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:30', 'unique:institutions,code,'.$institution->id],
            'type' => ['nullable', 'string', 'max:255'],
            'country_id' => ['nullable', 'exists:countries,id'],
        ]);

        $institution->update($validated);

        return redirect()->route('admin.institutions.index')->with('status', 'Institution mise a jour.');
    }

    public function destroy(Institution $institution): RedirectResponse
    {
        $institution->delete();

        return redirect()->route('admin.institutions.index')->with('status', 'Institution supprimee.');
    }
}
