<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Event;
use Carbon\Carbon;

class CalendarController extends Controller {
    public function index(Request $request) {
        // Honour ?year and ?month for prev/next navigation
        $year  = (int) $request->query('year',  now()->year);
        $month = (int) $request->query('month', now()->month);

        // Clamp to valid range
        if ($month < 1)  { $month = 12; $year--; }
        if ($month > 12) { $month = 1;  $year++; }

        $date = Carbon::createFromDate($year, $month, 1);

        // Fetch real events for this user and month
        $realEvents = Event::where('user_id', auth()->id())
            ->whereYear('start_time', $year)
            ->whereMonth('start_time', $month)
            ->get();

        $events = [];
        foreach ($realEvents as $e) {
            $events[] = [
                'day'   => Carbon::parse($e->start_time)->day,
                'title' => $e->title,
                'time'  => Carbon::parse($e->start_time)->format('H:i'),
                'cat'   => 'work',
                'color' => 'accent-blue',
            ];
        }

        // No events → empty list (no dummy fallback)

        return view('calendar.index', [
            'events'     => $events,
            'month'      => $date->format('F'),
            'year'       => $year,
            'monthNum'   => $month,
            'startDay'   => ($date->dayOfWeek),          // 0=Sun
            'totalDays'  => $date->daysInMonth,
            'todayDay'   => (now()->month === $month && now()->year === $year) ? now()->day : -1,
            'prevYear'   => $month === 1  ? $year - 1 : $year,
            'prevMonth'  => $month === 1  ? 12 : $month - 1,
            'nextYear'   => $month === 12 ? $year + 1 : $year,
            'nextMonth'  => $month === 12 ? 1  : $month + 1,
        ]);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'start_time'  => 'required|date',
            'end_time'    => 'nullable|date',
            'location'    => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $validated['end_time'] = $validated['end_time']
            ?? Carbon::parse($validated['start_time'])->addHour();
        $validated['user_id'] = auth()->id();
        $event = Event::create($validated);

        auth()->user()->notify(new \App\Notifications\GeneralNotification(
            'Event Scheduled',
            "Event \"{$event->title}\" has been scheduled for " . Carbon::parse($event->start_time)->format('M d, g:i A') . ".",
            'user',
            'violet'
        ));

        return back()->with('success', 'Event added successfully!');
    }
}

