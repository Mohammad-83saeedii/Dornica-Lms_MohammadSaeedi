<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Enums\CourseStatus;
use App\Models\Enrollment;
use App\Models\Order;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EnrollmentController extends Controller
{
    /**
     * ثبت‌نام در دوره
     */

    public function store(Request $request, Course $course)
    {
        try {
            $user = Auth::user();

            // جلوگیری از ثبت‌نام در دوره منتشرنشده
            if ($course->status !== CourseStatus::PUBLISHED) {
                return back()->with(
                    'error',
                    'این دوره در حال حاضر منتشر نشده است.'
                );
            }

            // جلوگیری از ثبت‌نام تکراری
            $alreadyEnrolled = Enrollment::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->exists();

            if ($alreadyEnrolled) {
                return back()->with(
                    'error',
                    'شما قبلاً در این دوره ثبت‌نام کرده‌اید.'
                );
            }

            // ثبت‌نام و ایجاد سفارش در یک تراکنش
            DB::transaction(function () use ($user, $course) {
                Enrollment::create([
                    'user_id' => $user->id,
                    'course_id' => $course->id,
                ]);

                Order::create([
                    'user_id' => $user->id,
                    'course_id' => $course->id,
                    'amount' => 0,
                    'status' => 'completed',
                ]);
            });

            return redirect()
                ->route('my-courses.index')
                ->with('success', 'ثبت‌نام شما با موفقیت انجام شد.');

        } catch (Exception $exception) {
            Log::error('Enrollment error: ' . $exception->getMessage(), [
                'user_id' => Auth::id(),
                'course_id' => $course->id,
            ]);

            return back()->with(
                'error',
                'خطایی هنگام ثبت‌نام رخ داد. لطفاً دوباره تلاش کنید.'
            );
        }
    }

    /**
     * نمایش دوره‌های ثبت‌نام‌شده کاربر
     */
    public function myCourses()
    {
        try {
            $courses = Auth::user()
                ->enrolledCourses()
                ->with(['category', 'teacher'])
                ->latest('enrollments.created_at')
                ->paginate(9);

            return view('my-courses.index', compact('courses'));

        } catch (Exception $exception) {
            Log::error('My courses error: ' . $exception->getMessage(), [
                'user_id' => Auth::id(),
            ]);

            return back()->with(
                'error',
                'خطایی در بارگذاری دوره‌های شما رخ داد.'
            );
        }
    }

    /**
     * نمایش جلسه دوره
     */

    public function showSession(Course $course, $sessionId)
    {
        try {
            // جلوگیری از مشاهده جلسات دوره منتشرنشده
            if ($course->status !== CourseStatus::PUBLISHED) {
                return redirect()
                    ->route('courses.index')
                    ->with('error', 'این دوره منتشر نشده است.');
            }

            // جلسه باید متعلق به همین دوره باشد
            $session = $course->sessions()->findOrFail($sessionId);

            // جلسات رایگان برای همه قابل مشاهده هستند
            if ($session->is_free_preview) {
                return view('courses.session', compact('course', 'session'));
            }

            // جلسات غیررایگان فقط برای کاربران واردشده
            if (! Auth::check()) {
                return redirect()
                    ->route('login')
                    ->with('error', 'برای مشاهده این جلسه ابتدا وارد حساب کاربری خود شوید.');
            }

            // بررسی ثبت‌نام کاربر در دوره
            $isEnrolled = Enrollment::where('user_id', Auth::id())
                ->where('course_id', $course->id)
                ->exists();

            if (! $isEnrolled) {
                return redirect()
                    ->route('courses.show', $course->slug)
                    ->with('error', 'برای مشاهده این جلسه باید در دوره ثبت‌نام کنید.');
            }

            return view('courses.session', compact('course', 'session'));

        } catch (Exception $exception) {
            Log::error('Show session error: ' . $exception->getMessage(), [
                'user_id' => Auth::id(),
                'course_id' => $course->id,
                'session_id' => $sessionId,
            ]);

            return redirect()
                ->route('courses.show', $course->slug)
                ->with('error', 'جلسه موردنظر پیدا نشد یا خطایی در بارگذاری آن رخ داد.');
        }
    }

}
