<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * Class Order
 *
 * @property int $id
 * @property int $user_id
 * @property int $course_id
 * @property int $amount
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Course $course
 * @property User $user
 *
 * @package App\Models
 */
class Order extends Model
{
	protected $table = 'orders';

	protected $casts = [
		'user_id' => 'int',
		'course_id' => 'int',
		'amount' => 'int'
	];

	protected $fillable = [
		'user_id',
		'course_id',
		'amount',
		'status'
	];

	public function course()
	{
		return $this->belongsTo(Course::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}
    /**
     * برچسب فارسی وضعیت سفارش
     */
    protected function statusLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->status ?? 'pending') {
                'paid' => 'پرداخت‌شده',
                'pending' => 'در انتظار پرداخت',
                'failed' => 'ناموفق',
                'cancelled' => 'لغوشده',
                'completed' => 'تکمیل‌شده',
                default => (string) $this->status,
            },
        );
    }


    protected function statusClass(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->status ?? 'pending') {
                'paid', 'completed' => 'success',
                'pending' => 'warning',
                'failed' => 'danger',
                default => 'muted',
            },
        );
    }
}
