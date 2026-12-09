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
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class EnrollmentController extends Controller
{
    /**
     * ثبت‌نام در دوره
     */
    public function store(Request $request, Course $course)
    {
        try {
            $user = Auth::user();

            // فقط کاربران عادی می‌توانند ثبت‌نام کنند
            if (! in_array($user->role?->name, [
                \App\Enums\RoleName::USER->value,
                \App\Enums\RoleName::SUPER_ADMIN->value,
            ], true)) {
                return back()->with('error', 'شما اجازه ثبت‌نام در دوره را ندارید.');
            }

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
            // دوره‌های پیش‌نویس هم باید در دوره‌های من باقی بمانند
            // چون کاربر قبلاً در آن‌ها ثبت‌نام کرده است.
            $courses = Auth::guard('web')->user()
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
            // جلسه باید متعلق به همین دوره باشد
            $session = $course->sessions()->findOrFail($sessionId);

            // بررسی ثبت‌نام کاربر فقط در همین دوره
            $webUser = Auth::guard('web')->user();

            $isEnrolled = $webUser !== null
                && Enrollment::where('user_id', $webUser->id)
                    ->where('course_id', $course->id)
                    ->exists();

            // مدیر فعال به همه جلسات دسترسی دارد
            $admin = Auth::guard('admin')->user();

            $isManager = $admin !== null && (bool) $admin->is_active;

            $canAccess = $isEnrolled || $isManager;

            // دوره پیش‌نویس فقط برای ثبت‌نام‌شده‌ها و مدیر فعال
            if (
                $course->status !== CourseStatus::PUBLISHED
                && ! $canAccess
            ) {
                abort(404);
            }

            // جلسه پیش‌نمایش برای همه قابل مشاهده است
            if ($session->is_free_preview) {
                return view('courses.session', compact('course', 'session'));
            }

            // جلسات اصلی: ابتدا ورود به حساب کاربری
            if (! Auth::guard('web')->check() && ! $isManager) {
                return redirect()
                    ->route('login')
                    ->with(
                        'error',
                        'برای مشاهده این جلسه ابتدا وارد حساب کاربری خود شوید.'
                    );
            }

            // سپس بررسی ثبت‌نام در همین دوره
            if (! $canAccess) {
                return redirect()
                    ->route('courses.show', $course->slug)
                    ->with(
                        'error',
                        'برای مشاهده این جلسه باید در دوره ثبت‌نام کنید.'
                    );
            }

            return view('courses.session', compact('course', 'session'));

        } catch (HttpExceptionInterface $exception) {
            throw $exception;

        } catch (ModelNotFoundException $exception) {
            abort(404);

        } catch (Exception $exception) {
            Log::error('Show session error: ' . $exception->getMessage(), [
                'user_id' => Auth::id(),
                'course_id' => $course->id,
                'session_id' => $sessionId,
            ]);

            return redirect()
                ->route('courses.index')
                ->with(
                    'error',
                    'جلسه موردنظر پیدا نشد یا خطایی در بارگذاری آن رخ داد.'
                );
        }
    }
}
