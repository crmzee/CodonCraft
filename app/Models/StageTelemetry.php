<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StageTelemetry extends Model
{
    protected $fillable = [
        'student_id',
        'stage_id',
        'duration_seconds',
        'accuracy_percentage',
        'hints_used',
        'is_completed',
        'next_stage_code',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'accuracy_percentage' => 'float',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(Stage::class);
    }
}