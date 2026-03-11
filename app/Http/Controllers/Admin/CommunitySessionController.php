<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCommunitySessionRequest;
use App\Http\Requests\Admin\UpdateCommunitySessionRequest;
use App\Models\CommunitySession;
use App\Models\Organ;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CommunitySessionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:session.manage');
    }

    public function index(): View
    {
        $sessions = CommunitySession::query()
            ->with(['organ', 'creator'])
            ->latest()
            ->paginate(15);

        return view('admin.sessions.index', compact('sessions'));
    }

    public function create(): View
    {
        $organs = Organ::query()->orderBy('name')->get();

        return view('admin.sessions.create', compact('organs'));
    }

    public function store(StoreCommunitySessionRequest $request): RedirectResponse
    {
        CommunitySession::query()->create([
            ...$request->validated(),
            'created_by' => $request->user()?->id,
        ]);

        return redirect()->route('admin.sessions.index')->with('status', 'Session creee.');
    }

    public function edit(CommunitySession $session): View
    {
        $organs = Organ::query()->orderBy('name')->get();

        return view('admin.sessions.edit', compact('session', 'organs'));
    }

    public function update(UpdateCommunitySessionRequest $request, CommunitySession $session): RedirectResponse
    {
        $session->update($request->validated());

        return redirect()->route('admin.sessions.index')->with('status', 'Session mise a jour.');
    }

    public function destroy(CommunitySession $session): RedirectResponse
    {
        $session->delete();

        return redirect()->route('admin.sessions.index')->with('status', 'Session supprimee.');
    }
}
