<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:reference.manage');
    }

    public function index(): View
    {
        $countries = Country::query()->latest()->paginate(15);

        return view('admin.referential.countries.index', compact('countries'));
    }

    public function create(): View
    {
        return view('admin.referential.countries.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code_iso' => ['required', 'string', 'size:3', 'unique:countries,code_iso'],
            'flag_url' => ['nullable', 'url'],
            'region' => ['nullable', 'string', 'max:255'],
        ]);

        Country::query()->create($validated);

        return redirect()->route('admin.countries.index')->with('status', 'Etat membre cree.');
    }

    public function edit(Country $country): View
    {
        return view('admin.referential.countries.edit', compact('country'));
    }

    public function update(Request $request, Country $country): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code_iso' => ['required', 'string', 'size:3', 'unique:countries,code_iso,'.$country->id],
            'flag_url' => ['nullable', 'url'],
            'region' => ['nullable', 'string', 'max:255'],
        ]);

        $country->update($validated);

        return redirect()->route('admin.countries.index')->with('status', 'Etat membre mis a jour.');
    }

    public function destroy(Country $country): RedirectResponse
    {
        $country->delete();

        return redirect()->route('admin.countries.index')->with('status', 'Etat membre supprime.');
    }
}
