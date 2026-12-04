<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StageTelemetry extends Model
{
    protected $fillable = [
        'player_id',
        'stage_id',
        'duration_seconds',
        'accuracy_percentage',
        'hints_used',
        'remaining_health',
        'is_completed',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'accuracy_percentage' => 'float',
    ];

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(Stage::class);
    }
}