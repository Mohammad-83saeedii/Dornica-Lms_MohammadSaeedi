<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use App\Http\Requests\Admin\StoreCourseRequest;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Admin\UpdateCourseRequest;
use Illuminate\Support\Facades\Storage;

use App\Models\User;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Course::with(['category', 'teacher']);

            if ($search = $request->input('q')) {
                $query->where('title', 'like', "%{$search}%");
            }

            if ($categoryId = $request->input('category')) {
                $query->where('category_id', $categoryId);
            }

            $sort = $request->input('sort', 'latest');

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

    public function create()
    {
        try {
            $categories = Category::all();

            $teachers = User::where('is_teacher', true)->get();

            return view('admin.courses.create', compact('categories', 'teachers'));

        } catch (Exception $exception) {
            Log::error('Admin course create error: ' . $exception->getMessage());

            return redirect()
                ->route('admin.courses.index')
                ->with('error', 'خطایی در بارگذاری فرم ایجاد دوره رخ داد.');
        }
    }


    public function store(StoreCourseRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();

            $data['image'] = $request->file('image')
                ->store('courses', 'public');

            Course::create($data);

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


    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('image')) {
                $newImage = $request->file('image')
                    ->store('courses', 'public');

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

                return redirect()
                    ->route('admin.courses.index')
                    ->with('success', 'دوره با موفقیت ویرایش شد.');
            }

            $course->update($data);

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

    public function destroy(Course $course): RedirectResponse
    {
        try {
            if ($course->enrollments()->exists()) {
                return back()->with(
                    'error',
                    'این دوره دارای کاربران ثبت‌نام‌شده است و امکان حذف آن وجود ندارد.'
                );
            }

            if ($course->image && Storage::disk('public')->exists($course->image)) {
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
