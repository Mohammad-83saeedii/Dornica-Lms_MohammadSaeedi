<?php
namespace Database\Seeders;

use App\Enums\CourseStatus;
use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@dornica.test')->first();
        $programming = Category::where('slug', 'programming')->first();

        $mentor = User::where('email', 'mentor@dornica.test')->firstOrFail();

        Course::firstOrCreate(
            ['slug' => 'laravel-mastery'],
            [
                'category_id' => $programming->id,
                'teacher_id' =>  $mentor->id,
                'title' => 'دوره جامع لاراول',
                'short_description' => 'از صفر تا صد',
                'description' => 'توضیحات کامل دوره...',
                'status' => CourseStatus::PUBLISHED->value,
            ]
        );
    }
}
