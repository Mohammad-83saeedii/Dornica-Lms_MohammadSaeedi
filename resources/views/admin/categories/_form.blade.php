<div class="space-y-5">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">عنوان دسته‌بندی</label>
        <input type="text" name="title" value="{{ old('title', $category->title ?? '') }}"
               class="w-full border border-gray-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 outline-none">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">نامک (slug)</label>
        <input type="text" name="slug" dir="ltr" value="{{ old('slug', $category->slug ?? '') }}"
               class="w-full border border-gray-200 rounded-xl py-3 px-4 focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 outline-none">
    </div>

    <div class="flex gap-3">
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl transition">
            ذخیره
        </button>
        <a href="{{ route('admin.categories.index') }}" class="px-6 py-3 rounded-xl border border-gray-200 text-gray-600">
            بازگشت
        </a>
    </div>
</div>
