<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Notifications\DatabaseNotification;

class NotificationCenterController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:notification.read');
    }

    public function index(): View
    {
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->paginate(20);

        return view('admin.notifications.index', compact('notifications'));
    }

    public function markAsRead(DatabaseNotification $notification): RedirectResponse
    {
        abort_unless($notification->notifiable_id === auth()->id(), 403);

        if ($notification->read_at === null) {
            $notification->markAsRead();
        }

        return redirect()->route('admin.notifications.index')->with('status', 'Notification marquee comme lue.');
    }

    public function markAllAsRead(): RedirectResponse
    {
        auth()->user()->unreadNotifications->markAsRead();

        return redirect()->route('admin.notifications.index')->with('status', 'Toutes les notifications sont lues.');
    }
}
