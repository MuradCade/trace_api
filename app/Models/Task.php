<?php

namespace App\Models;

use App\Models\Milestone;
use App\Models\Project;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    public $timestamps = true;

    protected $fillable = ['content', 'task_status', 'task_priority', 'due_date', 'reminder_status', 'project_id', 'milestone_id'];

    protected $casts = [
        'due_date' => 'date',
        'reminder_status' => 'boolean',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function milestone(): BelongsTo
    {
        return $this->belongsTo(Milestone::class);
    }
}
