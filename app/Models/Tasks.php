<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Tasks extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status',
        'assigned_to'
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'assigned_to');
    }
}
