<?php
// app/Models/CourseSession.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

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
    /**
     * لینک ویدیو بدون فاصله‌ی اضافه (یا null)
     */
    protected function videoLink(): Attribute
    {
        return Attribute::make(
            get: function () {
                $url = trim($this->video_url ?? '');

                return $url === '' ? null : $url;
            },
        );
    }

    /**
     * کد ویدیوی آپارات؛ اگر لینک آپارات نباشد null
     */
    protected function aparatHash(): Attribute
    {
        return Attribute::make(
            get: function () {
                $url = $this->video_link;

                if (! $url) {
                    return null;
                }

                $host = strtolower(parse_url($url, PHP_URL_HOST) ?? '');
                $path = parse_url($url, PHP_URL_PATH) ?? '';

                if (
                    in_array($host, ['aparat.com', 'www.aparat.com'], true) &&
                    preg_match('~/(?:v|video/video/embed/videohash)/([a-zA-Z0-9_-]+)~', $path, $matches)
                ) {
                    return $matches[1];
                }

                return null;
            },
        );
    }
}
