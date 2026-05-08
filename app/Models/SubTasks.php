<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubTasks extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status',
        'task_id'
    ];
}
