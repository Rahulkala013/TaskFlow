<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Reminder;
use Carbon\Carbon;

class ReminderController extends Controller {
    public function index() {
        $realReminders = Reminder::where('user_id', auth()->id())->get();
        $reminders = [];
        foreach($realReminders as $r) {
            $reminders[] = [
                'id'       => $r->id,
                'title'    => $r->title,
                'desc'     => $r->description ?? '',
                'due'      => Carbon::parse($r->due_time)->format('M d, g:i A'),
                'raw_due'  => $r->due_time,
                'type'     => 'task',
                'priority' => $r->priority ?? 'medium',
                'done'     => $r->is_completed,
            ];
        }

        return view('reminders.index', ['reminders' => $reminders]);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:low,medium,high',
            'due_time'    => 'required|date',
        ]);
        $validated['user_id'] = auth()->id();
        $reminder = Reminder::create($validated);

        $dueFormatted = Carbon::parse($reminder->due_time)->format('M d, g:i A');
        auth()->user()->notify(new \App\Notifications\GeneralNotification(
            'Reminder Scheduled',
            "Reminder for \"{$reminder->title}\" is set for {$dueFormatted}.",
            'bell',
            'orange'
        ));

        return back()->with('success', 'Reminder added successfully!');
    }

    public function markDone(Reminder $reminder) {
        $reminder->update(['is_completed' => true]);

        auth()->user()->notify(new \App\Notifications\GeneralNotification(
            'Reminder Completed',
            "Reminder \"{$reminder->title}\" was marked as completed.",
            'check',
            'green'
        ));

        return back()->with('success', 'Reminder marked as done!');
    }

    public function destroy(Reminder $reminder) {
        $reminder->delete();
        return back()->with('success', 'Reminder deleted!');
    }
}
