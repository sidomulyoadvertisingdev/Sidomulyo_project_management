<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/Task.php
class Task extends Model
{
    protected $fillable = ['project_id', 'assigned_to', 'title', 'description', 'priority', 'status', 'due_date'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
