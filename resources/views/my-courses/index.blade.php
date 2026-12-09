{{-- resources/views/my-courses/index.blade.php --}}
@extends('layouts.app')
@section('title', 'دوره‌های من')

@section('content')
    <h1 class="text-2xl font-bold mb-6">دوره‌های من</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($courses as $course)
            <div class="bg-white rounded shadow overflow-hidden">
                <div class="w-full h-32 bg-gradient-to-br from-indigo-400 to-indigo-600 flex items-center justify-center text-white text-2xl font-bold">
                    {{ mb_substr($course->title, 0, 1) }}
                </div>
                <div class="p-4">
                    <h3 class="font-bold mb-2">{{ $course->title }}</h3>
                    @if($course->status === \App\Enums\CourseStatus::DRAFT)
                        <span class="inline-block text-xs bg-amber-100 text-amber-800 px-2 py-1 rounded mb-2">
                             پیش‌نویس — دسترسی ثبت‌نام‌شده
                         </span>
                    @endif
                    <p class="text-sm text-gray-500 mb-3">
                        مدرس: {{ $course->teacher->first_name }} {{ $course->teacher->last_name }}
                    </p>
                    <a href="{{ route('courses.show', $course->slug) }}" class="bg-indigo-600 text-white px-3 py-1 rounded text-sm hover:bg-indigo-700">
                        مشاهده جلسات
                    </a>
                </div>
            </div>
        @empty
            <p class="col-span-3 text-center text-gray-500 py-8">
                شما هنوز در هیچ دوره‌ای ثبت‌نام نکرده‌اید.
                <a href="{{ route('courses.index') }}" class="text-indigo-600">مشاهده دوره‌ها</a>
            </p>
        @endforelse
    </div>

    <div class="mt-6 flex justify-center">
        {{ $courses->links() }}
    </div>
@endsection
