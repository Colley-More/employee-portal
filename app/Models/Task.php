<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Task
 *
 * @property int $id
 * @property int $assigned_to
 * @property int $assigned_by
 * @property string $title
 * @property string|null $description
 * @property string $status
 * @property string $priority
 * @property \Illuminate\Support\Carbon|null $due_date
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $assignee
 * @property-read \App\Models\User $assigner
 */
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
