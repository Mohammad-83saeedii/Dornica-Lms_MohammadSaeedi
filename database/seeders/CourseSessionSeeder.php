<?php
namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseSession;
use Illuminate\Database\Seeder;

class CourseSessionSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::where('slug', 'laravel-mastery')->first();
        if(!$course) return;

        $sessions = [
            ['title' => 'جلسه اول: معرفی', 'order' => 1, 'free' => true],
            ['title' => 'جلسه دوم: نصب', 'order' => 2, 'free' => false],
        ];

        foreach ($sessions as $s) {
            CourseSession::firstOrCreate(
                ['course_id' => $course->id, 'session_order' => $s['order']],
                [
                    'title' => $s['title'],
                    'video_url' => 'https://example.com/video.mp4',
                    'is_free_preview' => $s['free'],
                ]
            );
        }
    }
}
