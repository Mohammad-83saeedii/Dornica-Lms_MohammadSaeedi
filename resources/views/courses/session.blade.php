{{-- resources/views/courses/session.blade.php --}}
@extends('layouts.app')
@section('title', $session->title)

@section('content')
    <div class="bg-white rounded shadow p-6">
        {{-- لینک بازگشت به صفحه دوره --}}
        <a href="{{ route('courses.show', $course->slug) }}" class="text-sm text-indigo-600">← بازگشت به دوره</a>

        <h1 class="text-2xl font-bold mt-3 mb-4">{{ $session->session_order }}. {{ $session->title }}</h1>

        @if($session->video_url)
            <video controls class="w-full rounded mb-4">
                <source src="{{ $session->video_url }}" type="video/mp4">
                مرورگر شما از ویدیو پشتیبانی نمی‌کند.
            </video>
        @else
            <p class="bg-gray-100 p-4 rounded text-gray-500 mb-4">ویدیو برای این جلسه ثبت نشده است.</p>
        @endif

        @if($session->short_description)
            <p class="text-gray-700">{{ $session->short_description }}</p>
        @endif
    </div>
@endsection
