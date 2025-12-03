<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'required|exists:projects,id',
        ]);

        Task::create([
            'name' => $request->name,
            'project_id' => $request->project_id,
        ]);

        return back();
    }

    
    public function toggle(Task $task)
    {
        $task->is_done = !$task->is_done;
        $task->save();

        return back();
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return back();
    }
}
