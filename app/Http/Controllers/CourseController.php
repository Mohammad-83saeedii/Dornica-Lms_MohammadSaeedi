<?php
// app/Http/Controllers/CourseController.php

namespace App\Http\Controllers;

use App\Enums\CourseStatus;
use App\Models\Category;
use App\Models\Course;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Course::published()->with('category');

            $search = $request->input('q');


            if ($search) {
                $query->where('title', 'like', "%{$search}%");
            }

            if ($categoryId = $request->input('category')) {
                $query->where('category_id', $categoryId);
            }

            $sort = $request->input('sort', 'latest');
            match ($sort) {
                'popular' => $query->withCount('enrollments')->orderByDesc('enrollments_count'),
                default   => $query->latest(),
            };

            $courses    = $query->paginate(9)->withQueryString();
            $categories = Category::all();

            return view('courses.index', compact('courses', 'categories', 'search', 'sort'));
        } catch (Exception $exception) {
            Log::error('Courses index error: ' . $exception->getMessage());

            return view('courses.index', [
                'courses'    => collect(),
                'categories' => collect(),
                'search'     => null,
                'sort'       => 'latest',
            ])->with('error', 'خطایی در بارگذاری دوره‌ها رخ داد.');
        }
    }

    public function show(Course $course)
    {
        try {
            $isEnrolled = auth()->check()
                && $course->enrollments()
                    ->where('user_id', auth()->id())
                    ->exists();

            // دوره منتشرنشده فقط برای کاربران ثبت‌نام‌شده قابل مشاهده است
            if (
                $course->status !== CourseStatus::PUBLISHED
                && ! $isEnrolled
            ) {
                abort(404);
            }

            $course->load([
                'category',
                'teacher',
                'sessions' => fn ($q) => $q->orderBy('session_order'),
            ]);

            return view('courses.show', compact('course', 'isEnrolled'));

        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $exception) {
            throw $exception;

        } catch (Exception $exception) {
            Log::error('Course show error: ' . $exception->getMessage(), [
                'course_id' => $course->id ?? null,
            ]);

            return redirect()
                ->route('courses.index')
                ->with('error', 'خطایی در بارگذاری دوره رخ داد.');
        }
    }
}
