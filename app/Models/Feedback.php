<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedbacks';

    protected $fillable = [
        'name',
        'rating',
        'liked_tags',
        'message',
    ];

    protected $casts = [
        'liked_tags' => 'array',
    ];
}