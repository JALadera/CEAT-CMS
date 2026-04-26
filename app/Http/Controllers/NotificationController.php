<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->notifications()->paginate(15);
        return view('notifications.index', compact('notifications'));
    }

    public function markAllRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return back()->with('success', 'All notifications marked as read.');
    }

    public function markRead(DatabaseNotification $notification)
    {
        if ($notification->notifiable_id === auth()->id()) {
            $notification->markAsRead();
        }
        
        if (request()->has('redirect')) {
            return redirect(request('redirect'));
        }

        return back()->with('success', 'Notification marked as read.');
    }

    public function readAndRedirect(DatabaseNotification $notification)
    {
        if ($notification->notifiable_id === auth()->id()) {
            $notification->markAsRead();
        }

        $url = $notification->data['url'] ?? route('dashboard');
        
        // Extract the path and query to ensure we use the current request's host/port
        // This prevents 404 errors if APP_URL doesn't include the port (e.g. :8000)
        $parsed = parse_url($url);
        $redirectPath = $parsed['path'] ?? '/';
        if (isset($parsed['query'])) {
            $redirectPath .= '?' . $parsed['query'];
        }
        
        return redirect($redirectPath);
    }
}
