@php($session = $session ?? null)

<div class="space-y-5">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">عنوان جلسه</label>
        <input type="text" name="title" value="{{ old('title', $session?->title) }}"
               class="w-full border border-gray-200 rounded-xl py-3 px-4 outline-none focus:border-indigo-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">توضیح کوتاه</label>
        <input type="text" name="short_description" value="{{ old('short_description', $session?->short_description) }}"
               class="w-full border border-gray-200 rounded-xl py-3 px-4 outline-none focus:border-indigo-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">ترتیب</label>
        <input type="number" min="1" name="session_order"
               value="{{ old('session_order', $session?->session_order ?? ($nextOrder ?? 1)) }}"
               class="w-full border border-gray-200 rounded-xl py-3 px-4 outline-none focus:border-indigo-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">لینک ویدیو</label>
        <input type="url" name="video_url" dir="ltr" value="{{ old('video_url', $session?->video_url) }}"
               class="w-full border border-gray-200 rounded-xl py-3 px-4 outline-none focus:border-indigo-500">
    </div>

    <label class="flex items-center gap-2">
        <input type="checkbox" name="is_free_preview" value="1"
            @checked(old('is_free_preview', $session?->is_free_preview))>
        <span class="text-sm text-gray-700">پیش‌نمایش رایگان</span>
    </label>

    <div class="flex gap-3">
        <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl">ذخیره</button>
        <a href="{{ route('admin.courses.sessions.index', $course) }}"
           class="px-6 py-3 rounded-xl border border-gray-200 text-gray-600">بازگشت</a>
    </div>
</div>
