<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\Volunteer;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShiftController extends Controller
{
    public function index()
    {
        $shifts = Shift::orderBy('date', 'desc')->get();
        $volunteers = Volunteer::with('member.user')->get();
        $tasks = Task::orderBy('date', 'desc')->get();
        
        return view('admin.shifts.index', compact('shifts', 'volunteers', 'tasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'startTime' => 'required',
            'endTime' => 'required',
            'volunteers' => 'nullable|array',
            'tasks' => 'nullable|array',
            'new_task' => 'nullable|string|max:255',
            'new_task_difficulty' => 'nullable|in:easy,medium,hard',
        ]);

        $tasks = $request->tasks ?? [];

        // Inline Task Creation
        if ($request->new_task) {
            $task = Task::create([
                'admin_id' => Auth::id(),
                'description' => $request->new_task,
                'difficulty' => $request->new_task_difficulty ?? 'easy',
                'date' => $request->date,
                'status' => 'pending'
            ]);
            $tasks[] = $task->description;
        }

        Shift::create([
            'admin_id' => Auth::id(),
            'date' => $request->date,
            'startTime' => $request->startTime,
            'endTime' => $request->endTime,
            'volunteers' => $request->volunteers,
            'tasks' => $tasks,
        ]);

        return back()->with('success', 'Shift scheduled successfully' . ($request->new_task ? ' and new task created' : ''));
    }

    public function update(Request $request, Shift $shift)
    {
        $request->validate([
            'date' => 'required|date',
            'startTime' => 'required',
            'endTime' => 'required',
            'volunteers' => 'nullable|array',
            'tasks' => 'nullable|array',
        ]);

        $shift->update([
            'date' => $request->date,
            'startTime' => $request->startTime,
            'endTime' => $request->endTime,
            'volunteers' => $request->volunteers,
            'tasks' => $request->tasks,
        ]);

        return back()->with('success', 'Shift updated successfully');
    }

    public function destroy(Shift $shift)
    {
        $shift->delete();
        return back()->with('success', 'Shift deleted successfully');
    }

    public function storeTask(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'difficulty' => 'required|in:easy,medium,hard',
            'date' => 'required|date',
        ]);

        Task::create([
            'admin_id' => Auth::id(),
            'description' => $request->description,
            'difficulty' => $request->difficulty,
            'date' => $request->date,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Task created successfully');
    }
}
