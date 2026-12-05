<?php

namespace App\Http\Controllers;

use App\Models\Course;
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
            // در صورت برابر بودن تعداد ثبت‌نام،
            // دوره جدیدتر اولویت دارد.
            $popularCourses = Course::published()
                ->with(['category', 'teacher'])
                ->withCount('enrollments')
                ->orderByDesc('enrollments_count')
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->take(6)
                ->get();

            return view('home', compact(
                'latestCourses',
                'popularCourses'
            ));

        } catch (Exception $exception) {

            Log::error('Home index error: ' . $exception->getMessage());

            return view('home', [
                'latestCourses' => collect(),
                'popularCourses' => collect(),
            ])->with('error', 'خطایی در بارگذاری صفحه اصلی رخ داد.');
        }
    }
}
