<?php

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
        'created_by' => 'int',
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

    /**
     * دسته‌بندی دوره
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * مدرس دوره
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * سازنده دوره
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    /**
     * جلسات دوره
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(CourseSession::class)
            ->orderBy('session_order');
    }

    /**
     * ثبت‌نام‌های دوره
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * دانشجویان دوره
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'enrollments')
            ->withTimestamps();
    }

    /**
     * دوره‌های منتشرشده
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where(
            'status',
            CourseStatus::PUBLISHED->value
        );
    }

    /**
     * آدرس تصویر دوره
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->image
                ? Storage::disk('public')->url($this->image)
                : null,
        );
    }

    /**
     * تعداد ثبت‌نام‌کنندگان
     */
//
}
