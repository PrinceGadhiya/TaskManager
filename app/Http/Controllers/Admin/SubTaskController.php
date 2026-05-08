<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubTasks;
use App\Models\Tasks;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SubTaskController extends Controller
{
    public function index($id, Request $request){
        $search = $request->search;
        $status = $request->status;
        $tasks = SubTasks::where('task_id', $id)
            ->where(function ($query) use ($search, $status) {
                if($search != ''){
                    $query->where('title', 'LIKE', "%{$search}%");
                }
                if($status != ''){
                    $query->where('status', 'LIKE', $status);
                }
            })->paginate(10);
        
        return view('admin.sub_tasks.index', compact('tasks', 'id', 'status', 'search'));
    }

    public function create($id){

        return view('admin.sub_tasks.create', compact('id'));
    }

    public function store($id, Request $request){
        $validated = $request->validate([
            'title' => ['required', 'max:255'],
            'description' => ['required']
        ]);

        try {
            DB::transaction(function () use($request, $id) {
                $task = \App\Models\SubTasks::create([
                    'title' => $request->title,
                    'description' => $request->description,
                    'task_id' => $id,
                    'status' => $request->status
                ]);
            });

            return redirect()->intended(route('admin.subTaskIndex', $id));
        } catch (\Throwable $th) {
            return redirect()->intended('/admin/dashboard');
        }
    }

    public function edit($id, Request $request){
        $task = SubTasks::find($id);

        return view('admin.sub_tasks.edit', compact('task'));
    }

    public function update($id, Request $request){
        $validated = $request->validate([
            'title' => ['required', 'max:255'],
            'description' => ['required']
        ]);

        try {
            $task = SubTasks::find($id);
            DB::transaction(function () use($request, $id) {
                $task = \App\Models\SubTasks::where('id', $id)->update([
                    'title' => $request->title,
                    'description' => $request->description,
                    'status' => $request->status,
                ]);
            });

            return redirect()->intended(route('admin.subTaskIndex', $task->task_id));
        } catch (\Throwable $th) {
            return redirect()->intended('/admin/dashboard');
        }
    }

    public function delete($id, Request $request){
        $oldtask = SubTasks::find($id);
        DB::transaction(function () use($request, $id) {
            $task = \App\Models\SubTasks::find($id);

            $task->delete();
        });

        return redirect()->intended(route('admin.subTaskIndex', $oldtask->task_id));
    }

    public function show($id, Request $request) {

        $task = SubTasks::find($id);
        
        return view('admin.sub_tasks.show', compact('task'));
    }
}
