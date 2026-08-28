<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{


    // save new task
   public function store(Request $request)
{
    $task = new Task();

    $task->title = $request->title;

    $task->save();
     $tasks = Task::all();

    return response()->json($tasks);
}




    // save after updete
    public function update(Request $request)
    {
     $task = Task::find($request->id);
     $task->title = $request->title;


        $task->save();
     $tasks = Task::all();


    return response()->json($tasks);
    }


    // delete task
   public function destroy(Request $request)
{
    $task = Task::find($request->id);

    $task->delete();

    $tasks = Task::all();

    return response()->json($tasks);
}
}
