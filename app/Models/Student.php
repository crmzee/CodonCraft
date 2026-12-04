<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'id',
        'anonymous_name',
    ];

    public $incrementing = false;
    protected $keyType = 'string';

    public function telemetries(): HasMany
    {
        return $this->hasMany(StageTelemetry::class);
    }
}