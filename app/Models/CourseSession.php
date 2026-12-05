<?php
// app/Models/CourseSession.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseSession extends Model
{
    use SoftDeletes;
    protected $table = 'course_sessions';

    protected $casts = [
        'course_id' => 'int',
        'session_order' => 'int',
        'is_free_preview' => 'bool',
    ];

    protected $fillable = [
        'course_id',
        'title',
        'short_description',
        'session_order',
        'video_url',
        'is_free_preview',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
