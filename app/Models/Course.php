<?php
// app/Models/Course.php

namespace App\Models;

use App\Enums\CourseStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;


class Course extends Model
{
    use SoftDeletes;
    protected $table = 'courses';

    protected $casts = [
        'category_id' => 'int',
        'teacher_id' => 'int',
        'status' => CourseStatus::class,
    ];

    protected $fillable = [
        'category_id',
        'teacher_id',
        'title',
        'slug',
        'image',
        'short_description',
        'description',
        'status',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(CourseSession::class)->orderBy('session_order');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'enrollments')->withTimestamps();
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', CourseStatus::PUBLISHED->value);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->image
                ? Storage::disk('public')->url($this->image)
                : null,
        );
    }
    // تعداد ثبت‌نام‌کنندگان (برای محبوب‌ترین دوره‌ها)
    public function enrollmentsCount(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->enrollments()->count(),
        );
    }
}
