
@extends('layouts.admin')

@section('title', 'مدیریت دوره‌ها')

@section('content')

    <div class="space-y-6">

        {{-- عنوان صفحه --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">مدیریت دوره‌های آموزشی</h2>
                <p class="text-sm text-gray-500 mt-2">
                    مشاهده، جستجو و مدیریت دوره‌های آموزشی دورنیکا
                </p>
            </div>

            <a href="{{ route('admin.courses.create') }}"
               class="inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-xl shadow-sm transition">
                <i class="fas fa-plus"></i>
                <span>ایجاد دوره جدید</span>
            </a>
        </div>

        {{-- کارت جستجو و فیلتر --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">

            <form method="GET" action="{{ route('admin.courses.index') }}"
                  class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                <div class="lg:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        جستجوی دوره
                    </label>

                    <div class="relative">
                        <i class="fas fa-search absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                        <input type="text"
                               name="q"
                               value="{{ $search ?? '' }}"
                               placeholder="عنوان دوره را وارد کنید..."
                               class="w-full border border-gray-200 rounded-xl py-3 pr-11 pl-4 focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        دسته‌بندی
                    </label>

                    <select name="category"
                            class="w-full border border-gray-200 rounded-xl py-3 px-3 bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 outline-none">

                        <option value="">همه دسته‌بندی‌ها</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(request('category') == $category->id)>
                                {{ $category->title }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        مرتب‌سازی
                    </label>

                    <select name="sort"
                            class="w-full border border-gray-200 rounded-xl py-3 px-3 bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-500 outline-none">

                        <option value="latest" @selected(($sort ?? 'latest') === 'latest')>
                            جدیدترین
                        </option>

                        <option value="oldest" @selected(($sort ?? '') === 'oldest')>
                            قدیمی‌ترین
                        </option>

                    </select>
                </div>

                <div class="md:col-span-2 lg:col-span-4 flex flex-wrap items-center gap-3 pt-2">

                    <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl transition">
                        <i class="fas fa-filter ml-1"></i>
                        اعمال فیلتر
                    </button>

                    <a href="{{ route('admin.courses.index') }}"
                       class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-6 py-2.5 rounded-xl transition">
                        پاک کردن فیلترها
                    </a>

                </div>

            </form>
        </div>

        {{-- جدول دوره‌ها --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="flex items-center justify-between p-5 border-b border-gray-100">
                <div>
                    <h3 class="font-bold text-gray-800 text-lg">فهرست دوره‌ها</h3>
                    <p class="text-xs text-gray-500 mt-1">
                        دوره‌های ثبت‌شده در سامانه
                    </p>
                </div>

                <span class="text-sm text-gray-500">
                    تعداد نتایج:
                    <strong class="text-indigo-600">
                        {{ $courses->total() }}
                    </strong>
                </span>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-right whitespace-nowrap">

                    <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">دوره</th>
                        <th class="px-5 py-4 font-semibold">دسته‌بندی</th>
                        <th class="px-5 py-4 font-semibold">مدرس</th>
                        <th class="px-5 py-4 font-semibold">وضعیت</th>
                        <th class="px-5 py-4 font-semibold">تاریخ ثبت</th>
                        <th class="px-5 py-4 font-semibold text-center">عملیات</th>
                    </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                    @forelse($courses as $course)

                        <tr class="hover:bg-gray-50 transition">

                            {{-- اطلاعات دوره --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">

                                    <div class="w-14 h-14 rounded-xl overflow-hidden bg-indigo-50 flex-shrink-0">

                                        @if($course->image)
                                            <img src="{{ $course->imageUrl }}"
                                                 alt="{{ $course->title }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-indigo-400">
                                                <i class="fas fa-book-open text-xl"></i>
                                            </div>
                                        @endif

                                    </div>

                                    <div class="min-w-0">
                                        <p class="font-bold text-gray-800 truncate max-w-xs">
                                            {{ $course->title }}
                                        </p>

                                        <p class="text-xs text-gray-400 mt-1">
                                            {{ $course->slug }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            {{-- دسته‌بندی --}}
                            <td class="px-5 py-4 text-gray-600">
                                {{ $course->category->title ?? '-' }}
                            </td>

                            {{-- مدرس --}}
                            <td class="px-5 py-4 text-gray-600">
                                @if($course->teacher)
                                    {{ $course->teacher->first_name }}
                                    {{ $course->teacher->last_name }}
                                @else
                                    -
                                @endif
                            </td>

                            {{-- وضعیت --}}
                            <td class="px-5 py-4">

                                @if($course->status->value === 'published')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-green-50 text-green-700 text-xs font-medium">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                        منتشر شده
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-yellow-50 text-yellow-700 text-xs font-medium">
                                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>
                                        پیش‌نویس
                                    </span>
                                @endif

                            </td>

                            {{-- تاریخ --}}
                            <td class="px-5 py-4 text-gray-500 text-xs">
                                {{ $course->created_at->format('Y/m/d') }}
                            </td>

                            {{-- عملیات --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center justify-center gap-2">

                                    {{-- مدیریت جلسات --}}
                                    <a href="{{ route('admin.courses.sessions.index', $course) }}"
                                       title="مدیریت جلسات"
                                       class="w-9 h-9 flex items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 transition">
                                        <i class="fas fa-video"></i>
                                    </a>

                                    {{-- ویرایش --}}
                                    <a href="{{ route('admin.courses.edit', $course) }}"
                                       title="ویرایش دوره"
                                       class="w-9 h-9 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    {{-- حذف --}}
                                    {{-- حذف --}}
                                    <div class="relative group">

                                        @if($course->enrollments_count > 0)

                                            {{-- دوره دارای ثبت‌نام: دکمه غیرفعال، بدون هیچ عملیاتی --}}
                                            <button type="button"
                                                    disabled
                                                    aria-label="این دوره دارای ثبت‌نام است و قابل حذف نیست"
                                                    class="w-9 h-9 flex items-center justify-center rounded-lg bg-red-50 text-red-300 opacity-60 cursor-not-allowed">
                                                <i class="fas fa-trash"></i>
                                            </button>

                                            <div class="pointer-events-none absolute bottom-full left-0 mb-2 w-56 whitespace-normal rounded-lg bg-gray-800 px-3 py-2 text-right text-xs leading-5 text-white opacity-0 transition group-hover:opacity-100 z-20">
                                                این دوره {{ $course->enrollments_count }} ثبت‌نام دارد و قابل حذف نیست.
                                            </div>

                                        @else

                                            <form action="{{ route('admin.courses.destroy', $course) }}"
                                                  method="POST"
                                                  class="delete-course-form"
                                                  data-course-title="{{ $course->title }}">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        title="حذف دوره"
                                                        class="w-9 h-9 flex items-center justify-center rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition">
                                                    <i class="fas fa-trash"></i>
                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center py-16">

                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 mb-4">
                                        <i class="fas fa-book-open text-2xl"></i>
                                    </div>

                                    <p class="font-semibold text-gray-600">
                                        دوره‌ای پیدا نشد
                                    </p>

                                    <p class="text-xs text-gray-400 mt-2">
                                        هنوز دوره‌ای ثبت نشده یا نتیجه‌ای برای جستجوی شما وجود ندارد.
                                    </p>
                                </div>

                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            {{-- صفحه‌بندی --}}
            @if($courses->hasPages())
                <div class="p-5 border-t border-gray-100">
                    {{ $courses->links() }}
                </div>
            @endif

        </div>

    </div>

    {{-- مودال تأیید حذف دوره --}}
    <div id="deleteCourseModal"
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300">

        <div id="deleteCourseModalContent"
             class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-7 text-center transform scale-90 opacity-0 transition-all duration-300">

            <div class="w-20 h-20 mx-auto mb-5 rounded-full bg-red-100 flex items-center justify-center">
                <i class="fas fa-trash-alt text-3xl text-red-600"></i>
            </div>

            <h3 class="text-xl font-bold text-gray-800 mb-3">
                حذف دوره
            </h3>

            <p class="text-gray-500 text-sm leading-7 mb-2">
                آیا از حذف این دوره اطمینان دارید؟
            </p>

            <p id="deleteCourseTitle"
               class="text-indigo-600 font-bold text-sm mb-7 break-words">
            </p>

            <div class="flex items-center gap-3">

                <button type="button"
                        id="cancelDeleteCourse"
                        class="flex-1 px-5 py-3 rounded-xl bg-gray-100 text-gray-600 hover:bg-gray-200 transition">
                    انصراف
                </button>

                <button type="button"
                        id="confirmDeleteCourse"
                        class="flex-1 px-5 py-3 rounded-xl bg-red-600 text-white hover:bg-red-700 transition">
                    بله، حذف شود
                </button>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const modal = document.getElementById('deleteCourseModal');
            const modalContent = document.getElementById('deleteCourseModalContent');
            const courseTitle = document.getElementById('deleteCourseTitle');

            const cancelButton = document.getElementById('cancelDeleteCourse');
            const confirmButton = document.getElementById('confirmDeleteCourse');

            let selectedForm = null;

            function openModal(form) {
                selectedForm = form;

                courseTitle.textContent = form.dataset.courseTitle;

                modal.classList.remove('pointer-events-none');
                modal.classList.add('opacity-100');

                modalContent.classList.remove('scale-90', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }

            function closeModal() {
                modal.classList.remove('opacity-100');
                modal.classList.add('pointer-events-none');

                modalContent.classList.remove('scale-100', 'opacity-100');
                modalContent.classList.add('scale-90', 'opacity-0');

                selectedForm = null;
            }

            document.querySelectorAll('.delete-course-form').forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    openModal(form);
                });
            });

            cancelButton.addEventListener('click', closeModal);

            confirmButton.addEventListener('click', function () {
                if (selectedForm) {
                    selectedForm.submit();
                }
            });

            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && selectedForm) {
                    closeModal();
                }
            });

        });
    </script>

@endsection
