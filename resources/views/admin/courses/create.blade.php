
@extends('layouts.admin')

@section('title', 'ایجاد دوره جدید')

@section('content')

    <div class="max-w-5xl mx-auto space-y-6">

        {{-- عنوان صفحه --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">ایجاد دوره جدید</h2>
                <p class="text-sm text-gray-500 mt-2">
                    اطلاعات دوره آموزشی جدید را وارد کنید.
                </p>
            </div>

            <a href="{{ route('admin.courses.index') }}"
               class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-3 rounded-xl transition">
                <i class="fas fa-arrow-right"></i>
                بازگشت به فهرست دوره‌ها
            </a>
        </div>

        {{-- فرم ایجاد دوره --}}
        <form action="{{ route('admin.courses.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            @csrf

            <div class="p-6 border-b border-gray-100">
                <h3 class="font-bold text-gray-800">اطلاعات اصلی دوره</h3>
                <p class="text-xs text-gray-500 mt-1">
                    فیلدهای فرم را با دقت تکمیل کنید.
                </p>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- عنوان --}}
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                        عنوان دوره <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           id="title"
                           name="title"
                           value="{{ old('title') }}"
                           maxlength="200"
                           required
                           placeholder="مثلاً آموزش جامع PHP و Laravel"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                    @error('title')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- اسلاگ --}}
                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                        آدرس انگلیسی دوره <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           id="slug"
                           name="slug"
                           value="{{ old('slug') }}"
                           maxlength="200"
                           required
                           dir="ltr"
                           placeholder="php-laravel-complete"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                    @error('slug')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- دسته بندی --}}
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                        دسته‌بندی <span class="text-red-500">*</span>
                    </label>

                    <select id="category_id"
                            name="category_id"
                            required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-white outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        <option value="">انتخاب دسته‌بندی</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id') == $category->id)>
                                {{ $category->title }}
                            </option>
                        @endforeach

                    </select>

                    @error('category_id')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- مدرس --}}
                <div>
                    <label for="teacher_id" class="block text-sm font-medium text-gray-700 mb-2">
                        مدرس دوره <span class="text-red-500">*</span>
                    </label>

                    <select id="teacher_id"
                            name="teacher_id"
                            required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-white outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        <option value="">انتخاب مدرس</option>

                        @foreach($teachers ?? [] as $teacher)
                            <option value="{{ $teacher->id }}"
                                @selected(old('teacher_id') == $teacher->id)>
                                {{ $teacher->first_name }} {{ $teacher->last_name }}
                            </option>
                        @endforeach

                    </select>

                    @error('teacher_id')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- توضیح کوتاه --}}
                <div class="md:col-span-2">
                    <label for="short_description" class="block text-sm font-medium text-gray-700 mb-2">
                        توضیح کوتاه <span class="text-red-500">*</span>
                    </label>

                    <textarea id="short_description"
                              name="short_description"
                              rows="3"
                              maxlength="500"
                              required
                              placeholder="خلاصه‌ای از محتوای دوره بنویسید..."
                              class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('short_description') }}</textarea>

                    @error('short_description')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- توضیحات کامل --}}
                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        توضیحات کامل <span class="text-red-500">*</span>
                    </label>

                    <textarea id="description"
                              name="description"
                              rows="7"
                              required
                              placeholder="توضیحات کامل دوره را وارد کنید..."
                              class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('description') }}</textarea>

                    @error('description')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- وضعیت --}}
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                        وضعیت دوره <span class="text-red-500">*</span>
                    </label>

                    <select id="status"
                            name="status"
                            required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-white outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        <option value="draft" @selected(old('status', 'draft') === 'draft')>
                            پیش‌نویس
                        </option>

                        <option value="published" @selected(old('status') === 'published')>
                            منتشر شده
                        </option>

                    </select>

                    @error('status')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- تصویر --}}
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                        تصویر دوره <span class="text-red-500">*</span>
                    </label>
                    <input type="file"
                           id="image"
                           name="image"
                           accept="image/*"
                           required
                           oninvalid="this.setCustomValidity('لطفاً تصویر دوره را انتخاب کنید.')"
                           oninput="this.setCustomValidity('')">

                    <p class="text-xs text-gray-400 mt-2">
                        حداکثر حجم تصویر ۲ مگابایت است.
                    </p>

                    @error('image')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- دکمه‌ها --}}
            <div class="bg-gray-50 border-t border-gray-100 px-6 py-5 flex flex-wrap items-center justify-end gap-3">

                <a href="{{ route('admin.courses.index') }}"
                   class="px-6 py-3 rounded-xl bg-white border border-gray-200 text-gray-600 hover:bg-gray-100 transition">
                    انصراف
                </a>

                <button type="submit"
                        class="inline-flex items-center gap-2 px-7 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm transition">
                    <i class="fas fa-save"></i>
                    ثبت دوره
                </button>

            </div>

        </form>

    </div>

@endsection
