<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Player extends Model
{
    protected $fillable = [
        'username',
    ];

    public function telemetries(): HasMany
    {
        return $this->hasMany(StageTelemetry::class);
    }
}