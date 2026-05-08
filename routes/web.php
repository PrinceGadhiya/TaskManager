<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\TasksController;
use App\Http\Controllers\Admin\SubTaskController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsUser;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->middleware('auth',IsAdmin::class)->group(function () {
    Route::get('/dashboard',[AdminController::class, 'dashboard'])->name('admin.dashboard'); 
    Route::get('/user',[AdminController::class, 'UserIndex'])->name('admin.userIndex');  
});

Route::prefix('task')->middleware('auth')->group(function () {
    Route::get('/',[TasksController::class, 'index'])->name('admin.taskIndex');
    Route::get('/create',[TasksController::class, 'create'])->name('admin.taskCreate');
    Route::post('/store',[TasksController::class, 'store'])->name('admin.taskStore');
    Route::get('/edit/{id}',[TasksController::class, 'edit'])->name('admin.taskEdit');
    Route::post('/update/{id}',[TasksController::class, 'update'])->name('admin.taskUpdate');
    Route::post('/delete/{id}',[TasksController::class, 'delete'])->name('admin.taskDelete');
    Route::get('/show/{id}',[TasksController::class, 'show'])->name('admin.taskShow');
    Route::post('/updateStatus/{id}',[TasksController::class, 'updateStatus'])->name('admin.updateStatus');
    
    Route::get('/assign/{id}',[TasksController::class, 'assign'])->name('admin.taskAssign');
    Route::post('/assign/{id}',[TasksController::class, 'assignStore'])->name('admin.taskAssignStore');

    
    Route::get('/showall/{id}',[TasksController::class, 'showAll'])->name('admin.showAllTask');
});

Route::prefix('sub-task')->middleware('auth')->group(function () {
    Route::get('/{id}',[SubTaskController::class, 'index'])->name('admin.subTaskIndex');
    Route::get('/create/{id}',[SubTaskController::class, 'create'])->name('admin.subTaskCreate');
    Route::post('/store/{id}',[SubTaskController::class, 'store'])->name('admin.subTaskStore');
    Route::get('/edit/{id}',[SubTaskController::class, 'edit'])->name('admin.subTaskEdit');
    Route::post('/update/{id}',[SubTaskController::class, 'update'])->name('admin.subTaskUpdate');
    Route::post('/delete/{id}',[SubTaskController::class, 'delete'])->name('admin.subTaskDelete');
    Route::get('/show/{id}',[SubTaskController::class, 'show'])->name('admin.subTaskShow');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified',IsUser::class])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
