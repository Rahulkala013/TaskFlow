<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AnalyticsController extends Controller {

    public function index() {
        $userId = auth()->id();
        $tasks  = Task::where('user_id', $userId)->get();
        $total  = $tasks->count();
        $done   = $tasks->where('status', 'completed')->count();

        // ── Productivity score ──────────────────────────────────
        $score      = $total > 0 ? round(($done / $total) * 100) : 0;
        $scoreLabel = match(true) {
            $score >= 80 => 'Excellent',
            $score >= 60 => 'Good',
            $score >= 40 => 'Average',
            $score > 0   => 'Getting there',
            default      => 'No data',
        };

        // ── Bar chart: tasks completed per day (last 7 days) ────
        $barData = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $barData[] = [
                'day' => $day->format('D'),
                'val' => Task::where('user_id', $userId)
                    ->where('status', 'completed')
                    ->whereDate('updated_at', $day->toDateString())
                    ->count(),
            ];
        }

        // ── Category breakdown by priority ─────────────────────
        $categories = [
            ['label' => 'High',    'val' => $tasks->where('priority', 'high')->count(),   'color' => '#EF4444'],
            ['label' => 'Medium',  'val' => $tasks->where('priority', 'medium')->count(), 'color' => '#F59E0B'],
            ['label' => 'Low',     'val' => $tasks->where('priority', 'low')->count(),    'color' => '#22C55E'],
            ['label' => 'Done',    'val' => $done,                                        'color' => '#7C9DFF'],
        ];

        // ── Status breakdown for "goals" section ───────────────
        $goals = [
            ['title' => 'Tasks Completed',  'sub' => 'Overall', 'pct' => $score,  'color' => 'accent-blue'],
            ['title' => 'High Priority Done',
             'sub'   => 'Critical tasks',
             'pct'   => ($tasks->where('priority','high')->count() > 0)
                        ? round($tasks->where('priority','high')->where('status','completed')->count() / $tasks->where('priority','high')->count() * 100)
                        : 0,
             'color' => 'accent-violet'],
            ['title' => 'Tasks In Review',
             'sub'   => 'Awaiting sign-off',
             'pct'   => $total > 0 ? round($tasks->where('status','review')->count() / $total * 100) : 0,
             'color' => 'accent-green'],
        ];

        // ── Activity Intensity (last 105 days) ───────────────────
        $startDate = now()->subDays(105)->startOfDay();
        $completedTasks = Task::where('user_id', $userId)
            ->where('status', 'completed')
            ->where('updated_at', '>=', $startDate)
            ->get()
            ->groupBy(fn($t) => $t->updated_at->format('Y-m-d'));

        $activity = [];
        for ($w = 0; $w < 15; $w++) {
            $activity[$w] = [];
            for ($d = 0; $d < 7; $d++) {
                $dayDate = now()->subDays(105 - (($w * 7) + $d))->format('Y-m-d');
                $count = isset($completedTasks[$dayDate]) ? $completedTasks[$dayDate]->count() : 0;
                $activity[$w][$d] = min($count, 4);
            }
        }

        return view('analytics.index', compact('score', 'scoreLabel', 'barData', 'categories', 'goals', 'total', 'activity'));
    }

    public function exportReport() {
        $user = auth()->user();
        $tasks = Task::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();

        $totalTasks = $tasks->count();
        $completedTasks = $tasks->where('status', 'completed')->count();
        $score = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

        $pdf = Pdf::loadView('analytics.pdf', [
            'user' => $user,
            'tasks' => $tasks,
            'totalTasks' => $totalTasks,
            'completedTasks' => $completedTasks,
            'score' => $score
        ]);

        return $pdf->download('TaskFlow_Report.pdf');
    }
}
