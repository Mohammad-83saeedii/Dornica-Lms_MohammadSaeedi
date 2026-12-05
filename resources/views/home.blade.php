@extends('layouts.app')

@section('title', 'صفحه اصلی')

@section('content')

    <div class="container mx-auto px-4 py-8">

        {{-- معرفی سایت --}}
        <div class="gradient-bg text-white rounded-2xl p-8 md:p-12 mb-12">
            <h1 class="text-3xl font-bold mb-4">
                به دورنیکا خوش آمدید
            </h1>

            <p class="text-white/90 leading-8 mb-6">
                در دورنیکا می‌توانید دوره‌های آموزشی متنوع را
                مشاهده کنید و مهارت‌های خود را ارتقا دهید.
            </p>

            <a href="{{ route('courses.index') }}"
               class="inline-block bg-white text-indigo-600 px-6 py-3 rounded-lg font-bold">
                مشاهده همه دوره‌ها
            </a>
        </div>

        {{-- آخرین دوره‌ها --}}
        <section class="mb-12">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    آخرین دوره‌ها
                </h2>

                <a href="{{ route('courses.index') }}"
                   class="text-indigo-600 hover:text-indigo-800">
                    مشاهده همه
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse($latestCourses as $course)

                    @include('partials.course-card', [
                        'course' => $course
                    ])

                @empty

                    <p class="text-gray-500 col-span-3 text-center py-8">
                        هنوز دوره‌ای منتشر نشده است.
                    </p>

                @endforelse

            </div>

        </section>

        {{-- محبوب‌ترین دوره‌ها --}}
        <section class="mb-12">

            <h2 class="text-2xl font-bold text-gray-800 mb-6">
                محبوب‌ترین دوره‌ها
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse($popularCourses as $course)

                    @include('partials.course-card', [
                        'course' => $course
                    ])

                @empty

                    <p class="text-gray-500 col-span-3 text-center py-8">
                        هنوز دوره محبوبی وجود ندارد.
                    </p>

                @endforelse

            </div>

        </section>

    </div>

@endsection
