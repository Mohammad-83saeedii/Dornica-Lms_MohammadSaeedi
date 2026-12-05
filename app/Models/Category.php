<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Category
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Collection|Course[] $courses
 *
 * @package App\Models
 */
class Category extends Model
{
    use SoftDeletes;

	protected $table = 'categories';

	protected $fillable = [
		'title',
		'slug'
	];

	public function courses()
	{
		return $this->hasMany(Course::class);
	}
}
