<?php
// ...
class NotificationController extends Controller
{
    public function index()
    {
        // return view('notifications.index', ['notifications' => Auth::user()->notifications()->paginate(10)]);
        return view('notifications.index');
    }

    public function unread()
    {
        // return view('notifications.unread', ['notifications' => Auth::user()->unreadNotifications()->paginate(10)]);
        return view('notifications.unread');
    }
    
    // ... (show, markAsRead, markAllAsRead, destroy, clearAll, unreadCount)
}