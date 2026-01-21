<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskColumnValue extends Model
{
    protected $fillable = [
        'task_id',
        'project_column_id',
        'value',
    ];

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function projectColumn(): BelongsTo
    {
        return $this->belongsTo(ProjectColumn::class);
    }
}
