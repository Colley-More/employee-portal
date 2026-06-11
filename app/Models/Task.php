<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'assigned_to',
        'assigned_by',
        'title',
        'description',
        'status',
        'priority',
        'due_date',
    ];
    protected $casts = [
        'due_date' => 'date',
    ];
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
    public function assigner()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
