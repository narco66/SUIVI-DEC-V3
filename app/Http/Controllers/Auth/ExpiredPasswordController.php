<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ExpiredPasswordUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ExpiredPasswordController extends Controller
{
    public function edit(): View
    {
        return view('auth.expired-password');
    }

    public function update(ExpiredPasswordUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->forceFill([
            'password' => Hash::make((string) $request->input('password')),
            'password_changed_at' => now(),
            'must_change_password' => false,
        ])->save();

        return redirect()->route('dashboard')->with('status', 'Mot de passe mis a jour.');
    }
}
