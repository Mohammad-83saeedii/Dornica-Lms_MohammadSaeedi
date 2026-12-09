
{{-- resources/views/courses/session.blade.php --}}
@extends('layouts.app')
@section('title', $session->title)

@section('content')
    <style>
        .session-page {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: 45px 20px;
            background: linear-gradient(135deg, #f5f7ff, #f8f5ff, #f0f7ff);
        }

        .session-page::before,
        .session-page::after {
            content: "";
            position: absolute;
            z-index: -1;
            width: 500px;
            height: 500px;
            border-radius: 45%;
            filter: blur(65px);
            opacity: .20;
            animation: waveMove 14s ease-in-out infinite alternate;
        }

        .session-page::before {
            background: #818cf8;
            top: -220px;
            right: -120px;
        }

        .session-page::after {
            background: #c084fc;
            bottom: -250px;
            left: -130px;
            animation-delay: -7s;
        }

        @keyframes waveMove {
            0% { transform: translate(0, 0) rotate(0deg) scale(1); }
            50% { transform: translate(45px, 30px) rotate(12deg) scale(1.12); }
            100% { transform: translate(-25px, 55px) rotate(-10deg) scale(.95); }
        }

        .session-card {
            background: rgba(255,255,255,.88);
            border: 1px solid rgba(255,255,255,.9);
            border-radius: 22px;
            box-shadow: 0 12px 35px rgba(79,70,229,.08);
            backdrop-filter: blur(12px);
            padding: 24px;
        }

        .session-video {
            width: 100%;
            aspect-ratio: 16 / 9;
            display: block;
            background: #111827;
            border-radius: 16px;
            overflow: hidden;
        }

        .session-video iframe {
            width: 100%;
            height: 100%;
        }

        .session-description {
            line-height: 2.2;
            white-space: pre-line;
            color: #4b5563;
        }

        @media (max-width: 640px) {
            .session-page { padding: 25px 12px; }
            .session-card { padding: 17px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .session-page::before,
            .session-page::after {
                animation: none;
            }
        }
    </style>

    <div class="session-page">
        <div class="max-w-5xl mx-auto">

            {{-- عنوان جلسه --}}
            <div class="mb-6">
                <a href="{{ route('courses.show', $course->slug) }}"
                   class="inline-flex items-center gap-2 text-sm text-indigo-600 hover:text-indigo-800 transition">
                    ← بازگشت به صفحه دوره
                </a>

                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mt-4">
                    {{ $session->session_order }}. {{ $session->title }}
                </h1>
            </div>

            {{-- باکس اول: پخش ویدیو --}}
            <section class="session-card mb-6">
                <div class="flex items-center gap-2 mb-5">
                <span class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center">
                    ▶
                </span>
                    <h2 class="text-lg font-bold text-gray-800">ویدیوی آموزشی جلسه</h2>
                </div>




                @if($session->video_link)
                    @if($session->aparat_hash)
                        {{-- پخش ویدیوی آپارات --}}
                        <div class="session-video">
                            <iframe
                                src="https://www.aparat.com/video/video/embed/videohash/{{ $session->aparat_hash }}/vt/frame"
                                title="{{ $session->title }}"
                                allowFullScreen
                                loading="lazy"
                                class="w-full h-full rounded-2xl border-0">
                            </iframe>
                        </div>
                    @else
                        {{-- پخش فایل مستقیم ویدیو --}}
                        <video controls playsinline preload="metadata" class="session-video">
                            <source src="{{ $session->video_link }}"type="video/mp4">
                            مرورگر شما از ویدیو پشتیبانی نمی‌کند.
                        </video>
                    @endif
                @else
                    <div class="bg-gray-100 rounded-2xl p-10 text-center text-gray-500">
                        <p class="text-4xl mb-3">▶</p>
                        <p>ویدیو برای این جلسه ثبت نشده است.</p>
                    </div>
                @endif

            </section>

            {{-- باکس دوم: توضیحات جلسه --}}
            <section class="session-card">
                <div class="flex items-center gap-2 mb-4">
                <span class="w-9 h-9 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center">
                    ☰
                </span>
                    <h2 class="text-lg font-bold text-gray-800">توضیحات جلسه</h2>
                </div>

                @if($session->short_description)
                    <p class="session-description">{{ $session->short_description }}</p>
                @else
                    <p class="text-gray-400 text-sm">
                        توضیحاتی برای این جلسه ثبت نشده است.
                    </p>
                @endif
            </section>

        </div>
    </div>
@endsection
