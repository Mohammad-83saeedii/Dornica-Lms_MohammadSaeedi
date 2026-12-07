<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseSession;
use Illuminate\Database\Seeder;

class CourseSessionSeeder extends Seeder
{
    public function run(): void
    {
        $sessions = [
            ['order' => 1, 'title' => 'جلسه اول: معرفی', 'free' => true],
            ['order' => 2, 'title' => 'جلسه دوم: نصب و راه‌اندازی', 'free' => false],
            ['order' => 3, 'title' => 'جلسه سوم: شروع پروژه', 'free' => false],
        ];

        foreach (Course::all() as $course) {
            foreach ($sessions as $session) {
                CourseSession::firstOrCreate(
                    [
                        'course_id' => $course->id,
                        'session_order' => $session['order'],
                    ],
                    [
                        'title' => $session['title'],
                        'short_description' => 'توضیح کوتاه ' . $session['title'],
                        'video_url' => 'https://example.com/video.mp4',
                        'is_free_preview' => $session['free'],
                    ]
                );
            }
        }
    }
}
