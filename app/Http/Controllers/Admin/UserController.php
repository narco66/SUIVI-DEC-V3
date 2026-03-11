<?php

namespace App\Http\Controllers\Admin;

use App\Models\Country;
use App\Models\Department;
use App\Models\Direction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(User::class, 'user');
    }

    public function index(): View
    {
        $users = User::query()
            ->with('roles')
            ->latest()
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        $roles = Role::query()->orderBy('name')->get();
        $countries = Country::query()->orderBy('name')->get();
        $institutions = Institution::query()->orderBy('name')->get();
        $departments = Department::query()->orderBy('name')->get();
        $directions = Direction::query()->orderBy('name')->get();

        return view('admin.users.create', compact('roles', 'countries', 'institutions', 'departments', 'directions'));
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $user = User::query()->create([
            'name' => (string) $request->input('name'),
            'email' => (string) $request->input('email'),
            'phone' => $request->input('phone'),
            'password' => Hash::make((string) $request->input('password')),
            'code' => sprintf('USR-%s', Str::upper(Str::random(8))),
            'is_active' => $request->boolean('is_active', true),
            'must_change_password' => true,
            'password_changed_at' => now(),
            'locale' => (string) $request->input('locale', 'fr'),
            'timezone' => (string) $request->input('timezone', 'Africa/Libreville'),
            'country_id' => $request->input('country_id'),
            'institution_id' => $request->input('institution_id'),
            'department_id' => $request->input('department_id'),
            'direction_id' => $request->input('direction_id'),
        ]);

        $user->syncRoles($request->input('roles', []));

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Utilisateur cree avec succes.');
    }

    public function edit(User $user): View
    {
        $roles = Role::query()->orderBy('name')->get();
        $countries = Country::query()->orderBy('name')->get();
        $institutions = Institution::query()->orderBy('name')->get();
        $departments = Department::query()->orderBy('name')->get();
        $directions = Direction::query()->orderBy('name')->get();
        $user->load('roles');

        return view('admin.users.edit', compact('user', 'roles', 'countries', 'institutions', 'departments', 'directions'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $payload = [
            'name' => (string) $request->input('name'),
            'email' => (string) $request->input('email'),
            'phone' => $request->input('phone'),
            'is_active' => $request->boolean('is_active'),
            'must_change_password' => $request->boolean('must_change_password'),
            'locale' => (string) $request->input('locale', 'fr'),
            'timezone' => (string) $request->input('timezone', 'Africa/Libreville'),
            'country_id' => $request->input('country_id'),
            'institution_id' => $request->input('institution_id'),
            'department_id' => $request->input('department_id'),
            'direction_id' => $request->input('direction_id'),
        ];

        if ($request->filled('password')) {
            $payload['password'] = Hash::make((string) $request->input('password'));
            $payload['password_changed_at'] = now();
        }

        $user->update($payload);
        $user->syncRoles($request->input('roles', []));

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Utilisateur mis a jour avec succes.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Utilisateur supprime.');
    }
}
