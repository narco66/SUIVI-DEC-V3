<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organ;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrganController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:reference.manage');
    }

    public function index(): View
    {
        $organs = Organ::query()->with('parent')->latest()->paginate(15);

        return view('admin.referential.organs.index', compact('organs'));
    }

    public function create(): View
    {
        $parents = Organ::query()->orderBy('name')->get();

        return view('admin.referential.organs.create', compact('parents'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:30', 'unique:organs,code'],
            'level' => ['nullable', 'string', 'max:255'],
            'parent_id' => ['nullable', 'exists:organs,id'],
        ]);

        Organ::query()->create($validated);

        return redirect()->route('admin.organs.index')->with('status', 'Organe cree.');
    }

    public function edit(Organ $organ): View
    {
        $parents = Organ::query()->where('id', '!=', $organ->id)->orderBy('name')->get();

        return view('admin.referential.organs.edit', compact('organ', 'parents'));
    }

    public function update(Request $request, Organ $organ): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:30', 'unique:organs,code,'.$organ->id],
            'level' => ['nullable', 'string', 'max:255'],
            'parent_id' => ['nullable', 'exists:organs,id'],
        ]);

        $organ->update($validated);

        return redirect()->route('admin.organs.index')->with('status', 'Organe mis a jour.');
    }

    public function destroy(Organ $organ): RedirectResponse
    {
        $organ->delete();

        return redirect()->route('admin.organs.index')->with('status', 'Organe supprime.');
    }
}
