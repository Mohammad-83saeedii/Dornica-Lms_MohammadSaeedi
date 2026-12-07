<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('q');

        $categories = Category::withCount('courses')
            ->when($search, fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.categories.index', compact('categories', 'search'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        try {
            Category::create($request->validated());

            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'دسته‌بندی با موفقیت ایجاد شد.');
        } catch (Exception $exception) {
            Log::error('Category store error: ' . $exception->getMessage());

            return back()
                ->withErrors(['error' => 'خطایی در ثبت دسته‌بندی رخ داد.'])
                ->withInput();
        }
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        try {
            $category->update($request->validated());

            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'دسته‌بندی با موفقیت ویرایش شد.');
        } catch (Exception $exception) {
            Log::error('Category update error: ' . $exception->getMessage(), [
                'category_id' => $category->id,
            ]);

            return back()
                ->withErrors(['error' => 'خطایی در ویرایش دسته‌بندی رخ داد.'])
                ->withInput();
        }
    }

    public function destroy(Category $category): RedirectResponse
    {
        try {
            if ($category->courses()->exists()) {
                return back()->with(
                    'error',
                    'این دسته‌بندی دارای دوره است و امکان حذف آن وجود ندارد.'
                );
            }

            $category->delete();

            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'دسته‌بندی با موفقیت حذف شد.');
        } catch (Exception $exception) {
            Log::error('Category destroy error: ' . $exception->getMessage(), [
                'category_id' => $category->id,
            ]);

            return back()->with('error', 'خطایی در حذف دسته‌بندی رخ داد.');
        }
    }
}
