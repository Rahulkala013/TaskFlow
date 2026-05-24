<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Carbon\Carbon;

class TaskController extends Controller {

    public function index() {
        $tasks = Task::where('user_id', auth()->id())->get();

        $columns = [
            'todo'        => ['label' => 'To Do',       'color' => 'text-text-secondary', 'count' => 0, 'tasks' => []],
            'in_progress' => ['label' => 'In Progress',  'color' => 'text-accent-blue',    'count' => 0, 'tasks' => []],
            'review'      => ['label' => 'Review',       'color' => 'text-accent-orange',  'count' => 0, 'tasks' => []],
            'completed'   => ['label' => 'Completed',    'color' => 'text-accent-green',   'count' => 0, 'tasks' => []],
        ];

        foreach ($tasks as $task) {
            $status = $task->status;
            if (isset($columns[$status])) {
                $columns[$status]['count']++;
                $columns[$status]['tasks'][] = [
                    'id'        => $task->id,
                    'title'     => $task->title,
                    'desc'      => $task->description,
                    'priority'  => $task->priority,
                    'due'       => $task->due_date ? Carbon::parse($task->due_date)->format('M d') : '',
                    'assignees' => [strtoupper(substr(auth()->user()->first_name, 0, 2))],
                    'tags'      => [$task->priority],
                ];
            }
        }

        return view('tasks.index', ['columns' => $columns, 'project' => 'My Tasks']);
    }

    public function store(Request $request) {
        $request->validate([
            'title'       => 'required|string|max:255',
            'priority'    => 'required|in:low,medium,high',
            'due_date'    => 'nullable|date',
            'description' => 'nullable|string',
            'status'      => 'nullable|in:todo,in_progress,review,completed',
        ]);

        $task = Task::create([
            'user_id'     => auth()->id(),
            'title'       => $request->title,
            'priority'    => $request->priority,
            'due_date'    => $request->due_date,
            'description' => $request->description,
            'status'      => $request->status ?? 'todo',
        ]);

        auth()->user()->notify(new \App\Notifications\GeneralNotification(
            'New Task Created',
            "You created the task: \"{$task->title}\"",
            'check',
            'blue'
        ));

        return back()->with('success', 'Task created successfully!');
    }

    public function updateStatus(Request $request, Task $task) {
        $request->validate([
            'status' => 'required|in:todo,in_progress,review,completed',
        ]);

        // Ensure user owns this task
        if ($task->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorised'], 403);
        }

        $task->update(['status' => $request->status]);

        $statusLabels = [
            'todo' => 'To Do',
            'in_progress' => 'In Progress',
            'review' => 'Review',
            'completed' => 'Completed'
        ];
        
        $statusLabel = $statusLabels[$request->status] ?? $request->status;
        $color = $request->status === 'completed' ? 'green' : ($request->status === 'review' ? 'orange' : 'blue');
        $icon = $request->status === 'completed' ? 'check' : 'bell';

        auth()->user()->notify(new \App\Notifications\GeneralNotification(
            'Task Status Updated',
            "Task \"{$task->title}\" is now \"{$statusLabel}\".",
            $icon,
            $color
        ));

        return response()->json(['success' => true]);
    }

    public function destroy(Task $task) {
        if ($task->user_id != auth()->id()) {
            return back()->withErrors(['error' => 'Unauthorised']);
        }

        $task->delete();
        return back()->with('success', 'Task deleted!');
    }
}
