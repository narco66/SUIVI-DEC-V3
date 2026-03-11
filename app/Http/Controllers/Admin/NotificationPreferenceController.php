<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateNotificationPreferenceRequest;
use App\Models\NotificationPreference;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class NotificationPreferenceController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:notification.manage');
    }

    public function edit(): View
    {
        $preference = NotificationPreference::query()->firstOrCreate(['user_id' => auth()->id()]);

        return view('admin.notifications.preferences', compact('preference'));
    }

    public function update(UpdateNotificationPreferenceRequest $request): RedirectResponse
    {
        $preference = NotificationPreference::query()->firstOrCreate(['user_id' => auth()->id()]);
        $validated = $request->validated();

        $columns = [
            'validation_submitted_database',
            'validation_submitted_mail',
            'validation_final_database',
            'validation_final_mail',
            'operational_alert_database',
            'operational_alert_mail',
            'decision_update_database',
            'decision_update_mail',
            'system_database',
            'system_mail',
        ];

        $payload = [];
        foreach ($columns as $column) {
            $payload[$column] = (bool) ($validated[$column] ?? false);
        }

        $preference->update($payload);

        return redirect()->route('admin.notifications.preferences.edit')->with('status', 'Parametres de notification mis a jour.');
    }
}
