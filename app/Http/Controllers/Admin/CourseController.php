<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCourseRequest;
use App\Http\Requests\Admin\UpdateCourseRequest;
use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{

    /**
     * فهرست دوره‌ها
     */
    public function index(Request $request)
    {
        try {
            $user = auth()->user();

            $search = $request->input('q');
            $sort = $request->input('sort', 'latest');

            $query = Course::with(['category', 'teacher'])->withCount('enrollments');


            if ($search) {
                $query->where('title', 'like', "%{$search}%");
            }

            if ($categoryId = $request->input('category')) {
                $query->where('category_id', $categoryId);
            }

            match ($sort) {
                'oldest' => $query->oldest(),
                default => $query->latest(),
            };

            $courses = $query->paginate(10)->withQueryString();

            $categories = Category::all();

            return view('admin.courses.index', compact(
                'courses',
                'categories',
                'search',
                'sort'
            ));

        } catch (Exception $exception) {
            Log::error('Admin courses index error: ' . $exception->getMessage());

            return back()->with('error', 'خطایی در بارگذاری دوره‌ها رخ داد.');
        }
    }

    /**
     * فرم ایجاد دوره
     */
    public function create()
    {
        try {
            $categories = Category::all();

            $teachers = User::where('is_teacher', true)->get();

            return view('admin.courses.create', compact(
                'categories',
                'teachers'
            ));

        } catch (Exception $exception) {
            Log::error('Admin course create error: ' . $exception->getMessage());

            return redirect()
                ->route('admin.courses.index')
                ->with('error', 'خطایی در بارگذاری فرم ایجاد دوره رخ داد.');
        }
    }

    /**
     * ذخیره دوره جدید
     */
    public function store(StoreCourseRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();

            $image = $request->file('image')->store('courses', 'public');

            if (! $image) {
                throw new Exception('ذخیره تصویر دوره ناموفق بود.');
            }

            $course = new Course($data);

            // ثبت خودکار سازنده دوره
            $course->created_by = auth()->id();
            $course->image = $image;

            $course->save();

            return redirect()
                ->route('admin.courses.index')
                ->with('success', 'دوره با موفقیت ایجاد شد.');

        } catch (Exception $exception) {
            Log::error('Admin course store error: ' . $exception->getMessage());

            return back()
                ->withErrors(['error' => 'خطایی در ثبت دوره رخ داد.'])
                ->withInput();
        }
    }

    /**
     * فرم ویرایش دوره
     */
    public function edit(Course $course)
    {


        try {
            $course->load(['category', 'teacher']);

            $categories = Category::all();

            $teachers = User::where('is_teacher', true)->get();

            return view('admin.courses.edit', compact(
                'course',
                'categories',
                'teachers'
            ));

        } catch (Exception $exception) {
            Log::error('Admin course edit error: ' . $exception->getMessage());

            return redirect()
                ->route('admin.courses.index')
                ->with('error', 'خطایی در بارگذاری اطلاعات دوره رخ داد.');
        }
    }

    /**
     * ویرایش دوره
     */
    public function update(
        UpdateCourseRequest $request,
        Course $course
    ): RedirectResponse {


        try {
            $data = $request->validated();

            // مالک دوره نباید از طریق فرم تغییر کند
            unset($data['created_by']);

            if ($request->hasFile('image')) {
                $newImage = $request->file('image')->store('courses', 'public');

                if (! $newImage) {
                    throw new Exception('ذخیره تصویر جدید ناموفق بود.');
                }

                $oldImage = $course->image;

                $data['image'] = $newImage;

                $course->update($data);

                if (
                    $oldImage &&
                    Storage::disk('public')->exists($oldImage)
                ) {
                    Storage::disk('public')->delete($oldImage);
                }
            } else {
                $course->update($data);
            }

            return redirect()
                ->route('admin.courses.index')
                ->with('success', 'دوره با موفقیت ویرایش شد.');

        } catch (Exception $exception) {
            Log::error('Admin course update error: ' . $exception->getMessage(), [
                'course_id' => $course->id,
            ]);

            return back()
                ->withErrors(['error' => 'خطایی در ویرایش دوره رخ داد.'])
                ->withInput();
        }
    }

    /**
     * حذف دوره
     */
    public function destroy(Course $course): RedirectResponse
    {


        try {
            if ($course->enrollments()->exists()) {
                return back()->with(
                    'error',
                    'این دوره دارای کاربران ثبت‌نام‌شده است و امکان حذف آن وجود ندارد.'
                );
            }

            if (
                $course->image &&
                Storage::disk('public')->exists($course->image)
            ) {
                Storage::disk('public')->delete($course->image);
            }

            $course->delete();

            return redirect()
                ->route('admin.courses.index')
                ->with('success', 'دوره با موفقیت حذف شد.');

        } catch (Exception $exception) {
            Log::error('Admin course destroy error: ' . $exception->getMessage(), [
                'course_id' => $course->id,
            ]);

            return back()->with('error', 'خطایی در حذف دوره رخ داد.');
        }
    }
}
