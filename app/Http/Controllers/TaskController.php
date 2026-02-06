<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
   public function index()
    {
        $tasks = Auth::user()->tasks()->latest()->get();
        return view('dashboard', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required|min:3|max:255']);
        Auth::user()->tasks()->create(['title' => $request->title]);
        return redirect()->back();
    }

    public function toggle(Task $task)
    {
        if ($task->user_id === Auth::id()) {
            $task->completed = !$task->completed;
            $task->save();
        }
        return redirect()->back();
    }

    public function destroy(Task $task)
    {
        if ($task->user_id === Auth::id()) {
            $task->delete();
        }
        return redirect()->back();
}
}