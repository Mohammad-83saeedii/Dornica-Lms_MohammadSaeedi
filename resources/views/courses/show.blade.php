{{-- resources/views/courses/show.blade.php --}}
@extends('layouts.app')
@section('title', $course->title)

@section('content')
    <div class="bg-white rounded shadow p-6 mb-6">
        <div class="flex flex-col md:flex-row gap-6">

            {{-- تصویر دوره --}}
            @if($course->image)
                <div class="md:w-64 flex-shrink-0">
                    <img src="{{ $course->imageUrl }}" alt="{{ $course->title }}"
                         class="w-full h-48 object-cover rounded">
                </div>
            @endif

            <div class="flex-1">
                <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded">
                    {{ $course->category?->title }}
                </span>
                <h1 class="text-2xl font-bold mt-2 mb-3">{{ $course->title }}</h1>
                <p class="text-gray-700 mb-4">{{ $course->short_description }}</p>
                <p class="text-gray-500 text-sm">
                    مدرس: {{ $course->teacher ? $course->teacher->first_name . ' ' . $course->teacher->last_name : '—' }}
                </p>
                <p class="text-gray-500 text-sm">تعداد جلسات: {{ $course->sessions->count() }}</p>
            </div>

            <div class="md:w-64">
                @if($isEnrolled)
                    <div class="bg-green-50 border border-green-300 rounded p-4 text-center">
                        <p class="text-green-700 font-bold mb-2">✅ شما در این دوره ثبت‌نام کرده‌اید</p>
                        <a href="{{ route('my-courses.index') }}" class="text-sm text-indigo-600">رفتن به دوره‌های من</a>
                    </div>
                @else
                    <form method="POST" action="{{ route('courses.enroll', $course->slug) }}">
                        @csrf
                        <button class="w-full bg-indigo-600 text-white py-3 rounded hover:bg-indigo-700">
                            ثبت‌نام در دوره (رایگان)
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- توضیحات کامل --}}
    <div class="bg-white rounded shadow p-6 mb-6">
        <h2 class="text-xl font-bold mb-3">درباره این دوره</h2>
        <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $course->description }}</p>
    </div>

    {{-- لیست جلسات --}}
    <div class="bg-white rounded shadow p-6">
        <h2 class="text-xl font-bold mb-4">جلسات دوره</h2>

        <ul class="space-y-2">
            @forelse($course->sessions as $session)
                <li class="border rounded p-3 flex items-center justify-between">
                    <div>
                        <p class="font-medium">{{ $session->session_order }}. {{ $session->title }}</p>
                        @if($session->is_free_preview)
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded">پیش‌نمایش رایگان</span>
                        @endif
                    </div>

                    <div>
                        @if($canAccess)
                            <a href="{{ route('courses.session', [$course->slug, $session->id]) }}"
                               class="text-indigo-600 text-sm">تماشا</a>
                        @elseif($session->is_free_preview)
                            <a href="{{ route('courses.session', [$course->slug, $session->id]) }}"
                               class="text-green-600 text-sm hover:text-green-700">
                                تماشای پیش‌نمایش
                            </a>
                        @else
                            <span class="text-gray-400 text-sm">قفل</span>
                        @endif
                    </div>
                </li>
            @empty
                <p class="text-gray-500">جلسه‌ای ثبت نشده است.</p>
            @endforelse
        </ul>
    </div>
@endsection
