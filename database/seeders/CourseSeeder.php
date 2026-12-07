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
        $mentor = User::where('email', 'mentor@dornica.test')
            ->where('is_teacher', true)
            ->firstOrFail();

        $courses = [
            [
                'slug' => 'laravel-mastery',
                'category' => 'programming',
                'title' => 'دوره جامع لاراول',
                'short_description' => 'از صفر تا صد',
                'status' => CourseStatus::PUBLISHED,
            ],
            [
                'slug' => 'php-oop',
                'category' => 'programming',
                'title' => 'برنامه‌نویسی شی‌گرا در PHP',
                'short_description' => 'مفاهیم OOP با مثال‌های کاربردی',
                'status' => CourseStatus::PUBLISHED,
            ],
            [
                'slug' => 'responsive-web-design',
                'category' => 'web-design',
                'title' => 'طراحی وب ریسپانسیو',
                'short_description' => 'طراحی صفحه برای موبایل و دسکتاپ',
                'status' => CourseStatus::DRAFT,
            ],
        ];

        foreach ($courses as $item) {
            $category = Category::where('slug', $item['category'])->firstOrFail();

            Course::firstOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $category->id,
                    'teacher_id' => $mentor->id,
                    'title' => $item['title'],
                    'short_description' => $item['short_description'],
                    'description' => 'توضیحات کامل دوره: ' . $item['title'],
                    'status' => $item['status']->value,
                ]
            );
        }
    }
}
