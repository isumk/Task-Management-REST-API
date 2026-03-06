<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    //Show Tasks (with filtering + pagination)
    public function index(Request $request)
    {
        $query = Task::where('user_id', auth()->id());

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $tasks = $query->latest()->paginate(5);

        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    //Create Task
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255'
        ]);

        Task::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description
        ]);

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    //update task (mark as completed or update details)
    public function update(Request $request, Task $task)
    {
        $task->update([
            'title'=>$request->title,
            'description'=>$request->description,
            'status'=>$request->status
        ]);

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    //delete task
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->back();
    }
}
