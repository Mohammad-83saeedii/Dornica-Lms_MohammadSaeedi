
@extends('layouts.admin')

@section('title', 'ویرایش دوره')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">ویرایش دوره</h1>
                <p class="text-sm text-gray-500 mt-2">
                    ویرایش اطلاعات دوره {{ $course->title }}
                </p>
            </div>

            <a href="{{ route('admin.courses.index') }}"
               class="inline-flex items-center justify-center px-5 py-3 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 transition">
                بازگشت به لیست دوره‌ها
            </a>
        </div>

        {{-- Form --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">

            <form action="{{ route('admin.courses.update', $course) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-6">

                @csrf
                @method('PUT')

                {{-- Title and Slug --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            عنوان دوره
                        </label>

                        <input type="text"
                               name="title"
                               value="{{ old('title', $course->title) }}"
                               required
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('title')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            نامک (Slug)
                        </label>

                        <input type="text"
                               name="slug"
                               value="{{ old('slug', $course->slug) }}"
                               required
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('slug')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Category and Teacher --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            دسته‌بندی
                        </label>

                        <select name="category_id"
                                required
                                class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-white outline-none focus:border-indigo-500">

                            <option value="">انتخاب دسته‌بندی</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected(old('category_id', $course->category_id) == $category->id)>
                                    {{ $category->title }}
                                </option>
                            @endforeach

                        </select>

                        @error('category_id')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            استاد دوره
                        </label>

                        <select name="teacher_id"
                                required
                                class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-white outline-none focus:border-indigo-500">

                            <option value="">انتخاب استاد</option>

                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}"
                                    @selected(old('teacher_id', $course->teacher_id) == $teacher->id)>
                                    {{ $teacher->first_name }} {{ $teacher->last_name }}
                                </option>
                            @endforeach

                        </select>

                        @error('teacher_id')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Short Description --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        توضیح کوتاه
                    </label>

                    <textarea name="short_description"
                              rows="3"
                              required
                              class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-indigo-500">{{ old('short_description', $course->short_description) }}</textarea>

                    @error('short_description')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        توضیحات کامل
                    </label>

                    <textarea name="description"
                              rows="6"
                              required
                              class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-indigo-500">{{ old('description', $course->description) }}</textarea>

                    @error('description')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        وضعیت دوره
                    </label>

                    <select name="status"
                            required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-white outline-none focus:border-indigo-500">

                        <option value="draft"
                            @selected(old('status', $course->status->value) == 'draft')>
                            پیش‌نویس
                        </option>

                        <option value="published"
                            @selected(old('status', $course->status->value) == 'published')>
                            منتشر شده
                        </option>

                    </select>

                    @error('status')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Current Image --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        تصویر فعلی دوره
                    </label>

                    @if($course->image)
                        <img src="{{ $course->imageUrl }}"
                             alt="{{ $course->title }}"
                             class="w-40 h-32 object-cover rounded-xl border border-gray-200">
                    @else
                        <p class="text-sm text-gray-400">
                            برای این دوره تصویری ثبت نشده است.
                        </p>
                    @endif
                </div>

                {{-- New Image --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        تغییر تصویر دوره (اختیاری)
                    </label>

                    <input type="file"
                           name="image"
                           accept="image/*"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-white">

                    <p class="text-xs text-gray-400 mt-2">
                        در صورت انتخاب تصویر جدید، تصویر قبلی جایگزین می‌شود.
                    </p>

                    @error('image')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Buttons --}}
                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-gray-100">

                    <button type="submit"
                            class="px-8 py-3 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition">
                        ذخیره تغییرات
                    </button>

                    <a href="{{ route('admin.courses.index') }}"
                       class="px-8 py-3 rounded-xl border border-gray-200 text-gray-600 text-center hover:bg-gray-50 transition">
                        انصراف
                    </a>

                </div>

            </form>
        </div>
    </div>
@endsection
