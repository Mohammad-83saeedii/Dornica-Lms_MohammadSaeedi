{{-- resources/views/courses/index.blade.php --}}
@extends('layouts.app')
@section('title', 'دوره‌ها')

@section('content')
    <h1 class="text-2xl font-bold mb-6">دوره‌های آموزشی</h1>

    {{-- 🔍 جستجو و فیلتر --}}
    <form method="GET" action="{{ route('courses.index') }}" class="bg-white p-4 rounded shadow mb-6 flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-sm mb-1">جستجو</label>
            <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="عنوان دوره..." class="w-full border rounded p-2">
        </div>

        <div class="min-w-[180px]">
            <label class="block text-sm mb-1">دسته‌بندی</label>
            <select name="category" class="w-full border rounded p-2">
                <option value="">همه</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="min-w-[180px]">
            <label class="block text-sm mb-1">مرتب‌سازی</label>
            <select name="sort" class="w-full border rounded p-2">
                <option value="latest" @selected(($sort ?? '') === 'latest')>جدیدترین</option>
                <option value="popular" @selected(($sort ?? '') === 'popular')>محبوب‌ترین</option>
            </select>
        </div>

        <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">فیلتر</button>
        <a href="{{ route('courses.index') }}" class="text-gray-500 text-sm">پاک‌کردن</a>
    </form>

    {{-- لیست دوره‌ها --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        @forelse($courses as $course)
            @include('partials.course-card', ['course' => $course])
        @empty
            <p class="col-span-3 text-gray-500 text-center py-8">دوره‌ای یافت نشد.</p>
        @endforelse
    </div>

    {{-- صفحه‌بندی --}}
    <div class="flex justify-center">
        {{ $courses->links() }}
    </div>
@endsection
