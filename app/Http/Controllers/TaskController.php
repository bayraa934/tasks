<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::orderByRaw("
            CASE
                WHEN status = 'pending' THEN 1
                WHEN status = 'in_progress' THEN 2
                WHEN status = 'completed' THEN 3
            END
        ")->get();

        return view('task.index', compact('tasks'));
    }



    public function create(Request $request){
        return view('task.create',[
            'user' => $request->user(),
        ]);
    }

    public function store(Request $request){
        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'pending',
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('task.index');
    }

    public function update(Request $request, $id){
        $user = $request->user();
        $task = Task::findOrFail($id);
        return view('task.update' ,compact('user','task'));
    }

    public function edit(Request $request, $id){
        $user = $request->user();
        $task = Task::findOrFail($id);
        $task->title = $request->title;
        $task->description = $request->description;
        $task->status = $request->status;
        $task->save();
        return redirect()->route('task.index');

    }





}
