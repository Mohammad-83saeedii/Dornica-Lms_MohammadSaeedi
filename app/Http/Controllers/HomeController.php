<?php

namespace App\Http\Controllers;

use App\Enums\RoleName;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseSession;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function index()
    {
        try {
            // آخرین دوره‌ها
            $latestCourses = Course::published()
                ->with(['category', 'teacher'])
                ->withCount('enrollments')
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->take(6)
                ->get();

            // محبوب‌ترین دوره‌ها
            $popularCourses = Course::published()
                ->with(['category', 'teacher'])
                ->withCount('enrollments')
                ->orderByDesc('enrollments_count')
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->take(6)
                ->get();

            // آمار آکادمی
            $academyStats = [
                'courses' => Course::published()->count(),

                'students' => User::whereHas('role', function ($query) {
                    $query->where('name', RoleName::USER->value);
                })
                    ->where('is_teacher', false)
                    ->count(),

                'sessions' => CourseSession::whereHas('course', function ($query) {
                    $query->published();
                })->count(),

                'categories' => Category::count(),
            ];

            return view('home', compact(
                'latestCourses',
                'popularCourses',
                'academyStats'
            ));

        } catch (Exception $exception) {

            Log::error('Home index error: ' . $exception->getMessage());

            return view('home', [
                'latestCourses' => collect(),
                'popularCourses' => collect(),
                'academyStats' => [
                    'courses' => 0,
                    'students' => 0,
                    'sessions' => 0,
                    'categories' => 0,
                ],
            ])->with('error', 'خطایی در بارگذاری صفحه اصلی رخ داد.');
        }
    }
}
