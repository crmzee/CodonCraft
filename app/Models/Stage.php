<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Stage extends Model
{
    protected $fillable = [
        'stage_number',
        'stage_name',
        'zone',
        'description',
    ];

    public function telemetries(): HasMany
    {
        return $this->hasMany(StageTelemetry::class);
    }
}