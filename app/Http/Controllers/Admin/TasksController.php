<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tasks;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TasksController extends Controller
{
    public function index(Request $request){
        $search = $request->search;
        $status = $request->status;
        if(auth()->user()->role === 'user'){
            $user_id = auth()->user()->id;
            $tasks = Tasks::where('assigned_to', $user_id)
                ->where(function ($query) use ($search, $status) {
                    if($search != ''){
                        $query->where('title', 'LIKE', "%{$search}%");
                    }
                    if($status != ''){
                        $query->where('status', 'LIKE', $status);
                    }
                })->with('user')->paginate(10);
        }else{
            $tasks = Tasks::where(function ($query) use ($search, $status) {
                    if($search != ''){
                        $query->where('title', 'LIKE', "%{$search}%");
                    }
                    if($status != ''){
                        $query->where('status', 'LIKE', $status);
                    }
                })->with('user')->paginate(10);
        }
        
        return view('admin.tasks.index', compact('tasks', 'status', 'search'));
    }

    public function create(){
        $user_list = User::whereNot('role', 'admin')->get();

        return view('admin.tasks.create', compact('user_list'));
    }

    public function store(Request $request){
        $validated = $request->validate([
            'title' => ['required', 'max:255'],
            'description' => ['required']
        ]);

        try {
            DB::transaction(function () use($request) {
                if($request->status != 'pending'){
                    if($request->assigned_to == ''){
                        $request->status = 'pending';
                    }
                }
                $task = \App\Models\Tasks::create([
                    'title' => $request->title,
                    'description' => $request->description,
                    'status' => $request->status,
                    'assigned_to' => $request->assigned_to ?? 0,
                ]);
            });

            return redirect()->intended(route('admin.taskIndex'));
        } catch (\Throwable $th) {
            return redirect()->intended('/admin/dashboard');
        }
    }

    public function edit($id, Request $request){
        $task = Tasks::find($id);
        $user_list = User::whereNot('role', 'admin')->get();

        return view('admin.tasks.edit', compact('task', 'user_list'));
    }

    public function update($id, Request $request){
        $validated = $request->validate([
            'title' => ['required', 'max:255'],
            'description' => ['required']
        ]);

        try {

            DB::transaction(function () use($request, $id) {
                if($request->status != 'pending'){
                    if($request->assigned_to == ''){
                        $request->status = 'pending';
                    }
                }
                $task = \App\Models\Tasks::where('id', $id)->update([
                    'title' => $request->title,
                    'description' => $request->description,
                    'status' => $request->status,
                    'assigned_to' => $request->assigned_to ?? 0,
                ]);
            });

            return redirect()->intended(route('admin.taskIndex'));
        } catch (\Throwable $th) {
            return redirect()->intended('/admin/dashboard');
        }
    }

    public function delete($id, Request $request){
        DB::transaction(function () use($request, $id) {
            $task = \App\Models\Tasks::find($id);

            $task->delete();
        });

        return redirect()->intended(route('admin.taskIndex'));
    }

    public function assign($id, Request $request){
        $task = Tasks::find($id);
        $user_list = User::whereNot('role', 'admin')->get();

        return view('admin.tasks.assign', compact('task', 'user_list'));
    }

    public function assignStore($id, Request $request){
        $validated = $request->validate([
            'assigned_to' => ['required', 'integer']
        ]);

        try {
            DB::transaction(function () use($request, $id) {
                $task = \App\Models\Tasks::where('id', $id)->update([
                    'assigned_to' => $request->assigned_to ?? 0,
                ]);
            });

            return redirect()->intended(route('admin.taskIndex'));
        } catch (\Throwable $th) {
            return back()->withInput();
        }
    }

    public function show($id, Request $request) {

        $task = Tasks::find($id);
        $user_list = User::whereNot('role', 'admin')->get();
        
        return view('admin.tasks.show', compact('task', 'user_list'));
    }

    public function showAll($id, Request $request) {

        $tasks = Tasks::where('assigned_to', $id)->with('user')->get();
        
        return view('admin.tasks.showall', compact('tasks'));
    }

    public function updateStatus($id, Request $request){
        try {
            DB::transaction(function () use($request, $id) {
                $task = \App\Models\Tasks::find($id);
                $status = $request->status;
                if($task->assigned_to == ''){
                    $status = 'pending';
                }
                
                \App\Models\Tasks::where('id', $id)->update([
                    'status' => $status,
                ]);
            });

            return redirect()->intended(route('admin.taskIndex'));
        } catch (\Throwable $th) {
            return back()->withInput();
        }
    }
}
