<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseSession;
use Illuminate\Database\Seeder;

class CourseSessionSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::where('slug', 'laravel-mastery')
            ->firstOrFail();

        $sessions = [
            [
                'title' => 'جلسه اول: معرفی',
                'order' => 1,
                'free' => true,
                'description' => 'آشنایی با دوره لاراول',
            ],
            [
                'title' => 'جلسه دوم: نصب',
                'order' => 2,
                'free' => false,
                'description' => 'آموزش نصب و راه‌اندازی لاراول',
            ],
        ];

        foreach ($sessions as $session) {
            CourseSession::firstOrCreate(
                [
                    'course_id' => $course->id,
                    'session_order' => $session['order'],
                ],
                [
                    'title' => $session['title'],
                    'video_url' => 'https://example.com/video.mp4',
                    'is_free_preview' => $session['free'],
                    'short_description' => $session['description'],
                ]
            );
        }
    }
}
