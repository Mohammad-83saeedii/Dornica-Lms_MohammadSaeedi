<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Enums\RoleName;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Class User
 *
 * @property int $id
 * @property int $role_id
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property string $mobile
 * @property string $password
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Role $role
 * @property Collection|Course[] $courses
 * @property Collection|Enrollment[] $enrollments
 * @property Collection|Order[] $orders
 *
 * @package App\Models
 */
class User extends Authenticatable
{
    use SoftDeletes;


    protected $table = 'users';

    protected $casts = [
        'role_id' => 'int'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected $fillable = [
        'role_id',
        'first_name',
        'last_name',
        'email',
        'mobile',
        'password',
        'remember_token'
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function courses()
    {
        return $this->hasMany(Course::class, 'teacher_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // ============ متدهای کمکی نقش‌ها ============

    public function isSuperAdmin(): bool
    {
        return $this->role?->name === RoleName::SUPER_ADMIN->value;
    }

    public function isAdmin(): bool
    {
        return $this->role?->name === RoleName::ADMIN->value;
    }

    public function isAdminOrSuperAdmin(): bool
    {
        return $this->isSuperAdmin() || $this->isAdmin();
    }

    public function isMentor(): bool
    {
        return $this->role?->name === RoleName::MENTOR->value;
    }

    public function isStudent(): bool
    {
        return $this->role?->name === RoleName::STUDENT->value;
    }
    // دوره‌هایی که کاربر در آن‌ها ثبت‌نام کرده است
    public function enrolledCourses()
    {
        return $this->belongsToMany(Course::class, 'enrollments')->withTimestamps();
    }
}
