<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller {

    public function index() {
        $dbNotifications = auth()->user()->notifications()->orderBy('created_at', 'desc')->get();
        
        $notifications = $dbNotifications->map(function($n) {
            return [
                'id'    => $n->id,
                'title' => $n->data['title'] ?? '',
                'desc'  => $n->data['desc'] ?? '',
                'icon'  => $n->data['icon'] ?? 'bell',
                'color' => $n->data['color'] ?? 'blue',
                'read'  => !is_null($n->read_at),
                'time'  => $n->created_at ? $n->created_at->diffForHumans() : 'unknown',
            ];
        })->toArray();

        return view('notifications.index', ['notifications' => $notifications]);
    }

    public function markAllRead(Request $request) {
        auth()->user()->unreadNotifications->markAsRead();
        return back()->with('success', 'All notifications marked as read!');
    }

    public function clearAll(Request $request) {
        auth()->user()->notifications()->delete();
        return back()->with('success', 'All notifications cleared!');
    }
}
