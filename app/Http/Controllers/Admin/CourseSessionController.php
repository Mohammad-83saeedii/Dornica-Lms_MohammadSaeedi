<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CourseSessionRequest;
use App\Models\Course;
use App\Models\CourseSession;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

class CourseSessionController extends Controller
{
    public function index(Course $course)
    {
        $sessions = $course->sessions()->get(); // رابطه از قبل بر اساس session_order مرتب است

        // برای هشدار هنگام حذف جلسه
        $enrollmentsCount = $course->enrollments()->count();

        return view('admin.sessions.index', compact('course', 'sessions', 'enrollmentsCount'));
    }

    public function create(Course $course)
    {
        $nextOrder = ((int) $course->sessions()->max('session_order')) + 1;

        return view('admin.sessions.create', compact('course', 'nextOrder'));
    }

    public function store(CourseSessionRequest $request, Course $course): RedirectResponse
    {
        try {
            $data = $request->validated();
            $data['is_free_preview'] = $request->boolean('is_free_preview');

            $course->sessions()->create($data);

            return redirect()
                ->route('admin.courses.sessions.index', $course)
                ->with('success', 'جلسه با موفقیت ایجاد شد.');
        } catch (Exception $exception) {
            Log::error('Session store error: ' . $exception->getMessage(), [
                'course_id' => $course->id,
            ]);

            return back()
                ->withErrors(['error' => 'خطایی در ثبت جلسه رخ داد.'])
                ->withInput();
        }
    }

    public function edit(Course $course, CourseSession $session)
    {
        return view('admin.sessions.edit', compact('course', 'session'));
    }

    public function update(CourseSessionRequest $request, Course $course, CourseSession $session): RedirectResponse
    {
        try {
            $data = $request->validated();
            $data['is_free_preview'] = $request->boolean('is_free_preview');

            $session->update($data);

            return redirect()
                ->route('admin.courses.sessions.index', $course)
                ->with('success', 'جلسه با موفقیت ویرایش شد.');
        } catch (Exception $exception) {
            Log::error('Session update error: ' . $exception->getMessage(), [
                'session_id' => $session->id,
            ]);

            return back()
                ->withErrors(['error' => 'خطایی در ویرایش جلسه رخ داد.'])
                ->withInput();
        }
    }

    public function destroy(Course $course, CourseSession $session): RedirectResponse
    {
        try {
            // حذف قطعی: ایندکس یکتای (course_id, session_order) ردیف‌های حذف‌شده را هم می‌شمارد
            // و جلسه به جدول دیگری وابسته نیست.
            $session->forceDelete();

            return redirect()
                ->route('admin.courses.sessions.index', $course)
                ->with('success', 'جلسه با موفقیت حذف شد.');
        } catch (Exception $exception) {
            Log::error('Session destroy error: ' . $exception->getMessage(), [
                'session_id' => $session->id,
            ]);

            return back()->with('error', 'خطایی در حذف جلسه رخ داد.');
        }
    }
}
