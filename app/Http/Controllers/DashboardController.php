<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Carbon\Carbon;

class DashboardController extends Controller {

    public function index(Request $request) {
        $userId = auth()->id();

        // ── Stats ──────────────────────────────────────────────
        $tasks      = Task::where('user_id', $userId)->get();
        $total      = $tasks->count();
        $completed  = $tasks->where('status', 'completed')->count();
        $inProgress = $tasks->where('status', 'in_progress')->count();
        $overdue    = $tasks->filter(fn($t) =>
            $t->due_date && $t->due_date->lt(now()->startOfDay()) && $t->status !== 'completed'
        )->count();
        $dueToday   = $tasks->filter(fn($t) =>
            $t->due_date && $t->due_date->isToday() && $t->status !== 'completed'
        )->count();

        // ── Productivity trend ─────────────────────────────────
        $trendPeriod = $request->query('trend', 'this_week');
        $trendData = [];
        $trendLabels = [];

        if ($trendPeriod === 'last_week') {
            for ($i = 13; $i >= 7; $i--) {
                $day = now()->subDays($i);
                $trendLabels[] = $day->format('D');
                $trendData[] = Task::where('user_id', $userId)
                    ->where('status', 'completed')
                    ->whereDate('updated_at', $day->toDateString())
                    ->count();
            }
        } elseif ($trendPeriod === 'this_month') {
            for ($i = 3; $i >= 0; $i--) {
                $start = now()->subDays(($i + 1) * 7)->startOfDay();
                $end = now()->subDays($i * 7)->endOfDay();
                $trendLabels[] = 'Week ' . (4 - $i);
                $trendData[] = Task::where('user_id', $userId)
                    ->where('status', 'completed')
                    ->whereBetween('updated_at', [$start, $end])
                    ->count();
            }
        } else {
            // this_week (last 7 days)
            for ($i = 6; $i >= 0; $i--) {
                $day = now()->subDays($i);
                $trendLabels[] = $day->format('D');
                $trendData[] = Task::where('user_id', $userId)
                    ->where('status', 'completed')
                    ->whereDate('updated_at', $day->toDateString())
                    ->count();
            }
        }

        // ── Goal % ─────────────────────────────────────────────
        $goalPct = $total > 0 ? round(($completed / $total) * 100) : 0;

        // ── Deadlines: upcoming tasks with a due date ──────────
        $deadlineTasks = Task::where('user_id', $userId)
            ->whereNotNull('due_date')
            ->where('status', '!=', 'completed')
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        $deadlines = $deadlineTasks->map(fn($t) => [
            'title'    => $t->title,
            'project'  => ucfirst($t->priority) . ' Priority',
            'due'      => Carbon::parse($t->due_date)->diffForHumans(),
            'priority' => $t->priority,
            'icon'     => 'document',
        ])->toArray();

        // ── Workload: task counts by priority ──────────────────
        $workload = [
            ['label' => 'High Priority',   'pct' => $total ? round($tasks->where('priority', 'high')->count()   / $total * 100) : 0],
            ['label' => 'Medium Priority', 'pct' => $total ? round($tasks->where('priority', 'medium')->count() / $total * 100) : 0],
            ['label' => 'Low Priority',    'pct' => $total ? round($tasks->where('priority', 'low')->count()    / $total * 100) : 0],
        ];

        // ── Mini-calendar navigation ───────────────────────────
        $year  = (int) $request->query('cal_year',  now()->year);
        $month = (int) $request->query('cal_month', now()->month);
        if ($month < 1)  { $month = 12; $year--; }
        if ($month > 12) { $month = 1;  $year++; }

        $calDate  = Carbon::createFromDate($year, $month, 1);
        $todayDay = (now()->year === $year && now()->month === $month) ? now()->day : -1;

        $taskDueDays = Task::where('user_id', $userId)
            ->whereYear('due_date', $year)
            ->whereMonth('due_date', $month)
            ->pluck('due_date')
            ->map(fn($d) => Carbon::parse($d)->day)
            ->unique()->toArray();

        $userName = auth()->user()->first_name ?? 'User';

        return view('dashboard.index', [
            'user'      => ['name' => $userName, 'role' => auth()->user()->role ?? 'User', 'avatar' => strtoupper(substr($userName, 0, 2))],
            'stats'     => ['total' => $total, 'completed' => $completed, 'in_progress' => $inProgress, 'overdue' => $overdue, 'due_today' => $dueToday],
            'goal_pct'  => $goalPct,
            'trendData' => $trendData,
            'trendLabels' => $trendLabels,
            'deadlines' => $deadlines,
            'workload'  => $workload,
            // Mini-calendar
            'calendar_month' => $calDate->format('F Y'),
            'today_day'      => $todayDay,
            'cal_start_day'  => $calDate->dayOfWeek,
            'cal_total_days' => $calDate->daysInMonth,
            'cal_event_days' => $taskDueDays,
            'cal_prev_year'  => $month === 1  ? $year - 1 : $year,
            'cal_prev_month' => $month === 1  ? 12 : $month - 1,
            'cal_next_year'  => $month === 12 ? $year + 1 : $year,
            'cal_next_month' => $month === 12 ? 1  : $month + 1,
        ]);
    }
}
