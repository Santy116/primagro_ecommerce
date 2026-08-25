<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $layout = match ($user->role) {
            'admin' => 'layouts.admin.app',
            'pemilik' => 'layouts.pemilik.app',
            default => 'layouts.public.app',
        };

        $notifications = $user
            ->notifications()
            ->paginate(15);

        $unreadCount = $user
            ->unreadNotifications()
            ->count();

        return view('notifications.index', [
            'layout' => $layout,
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ]);
    }

    public function markAsRead(
        Request $request,
        string $notification
    ): RedirectResponse {
        $notification = $request->user()
            ->notifications()
            ->whereKey($notification)
            ->firstOrFail();

        $notification->markAsRead();

        return back()->with(
            'status',
            'Notifikasi telah ditandai sebagai dibaca.'
        );
    }

    public function markAllAsRead(Request $request): RedirectResponse
    {
        $request->user()
            ->unreadNotifications()
            ->update([
                'read_at' => now(),
            ]);

        return back()->with(
            'status',
            'Semua notifikasi telah ditandai sebagai dibaca.'
        );
    }
}