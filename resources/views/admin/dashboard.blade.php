
@extends('layouts.admin')

@section('title', 'داشبورد مدیریت')

@section('content')

    @php
        $usersCount = \App\Models\User::count();
        $coursesCount = \App\Models\Course::count();
        $categoriesCount = \App\Models\Category::count();
        $ordersCount = \App\Models\Order::count();

        $sessionsCount = \App\Models\CourseSession::count();
        $enrollmentsCount = \App\Models\Enrollment::count();

        $mentorsCount = \App\Models\User::whereHas('role', function ($q) {
            $q->where('name', 'mentor');
        })->count();

        $studentsCount = \App\Models\User::whereHas('role', function ($q) {
            $q->where('name', 'student');
        })->count();

        $totalRevenue = \App\Models\Order::sum('amount');

        $latestOrders = \App\Models\Order::with(['user', 'course'])
            ->latest()
            ->take(6)
            ->get();
    @endphp

    <div class="space-y-6 pb-8" dir="rtl">

        {{-- Welcome Section --}}
        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-l from-indigo-950 via-indigo-800 to-violet-700 p-5 text-white shadow-xl sm:p-7 lg:p-9">

            <div class="absolute -left-16 -top-20 h-56 w-56 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute -bottom-28 right-1/3 h-64 w-64 rounded-full bg-violet-400/20 blur-3xl"></div>

            <div class="relative z-10 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">

                <div class="min-w-0">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-medium text-indigo-100">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>
                    سیستم مدیریت دورنیکا
                </span>

                    <h1 class="mt-5 text-xl font-black sm:text-2xl lg:text-3xl">
                        خوش آمدید به پنل مدیریت
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-7 text-indigo-100">
                        از این بخش می‌توانید وضعیت کاربران، دوره‌های آموزشی،
                        سفارش‌ها و عملکرد کلی آکادمی دورنیکا را مدیریت کنید.
                    </p>
                </div>

                <div class="grid w-full grid-cols-2 gap-3 sm:w-auto sm:min-w-[280px]">

                    <div class="rounded-2xl border border-white/15 bg-white/10 px-4 py-4 backdrop-blur-md">
                        <p class="text-xs text-indigo-100">تاریخ امروز</p>
                        <p class="mt-2 text-base font-bold sm:text-lg">
                            {{ now()->format('Y/m/d') }}
                        </p>
                    </div>

                    <div class="rounded-2xl border border-white/15 bg-white/10 px-4 py-4 backdrop-blur-md">
                        <p class="text-xs text-indigo-100">ساعت</p>
                        <p id="dashboardClock" class="mt-2 text-base font-bold tabular-nums sm:text-lg">
                            {{ now()->format('H:i:s') }}
                        </p>
                    </div>

                </div>
            </div>
        </section>

        {{-- Statistics --}}
        <section>

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-black text-gray-800">آمار و اطلاعات</h2>
                    <p class="mt-1 text-sm text-gray-500">نمای کلی اطلاعات آکادمی</p>
                </div>

                <span class="rounded-xl bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-600">
                آمار کلی
            </span>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                @php
                    $statistics = [
     [
         'title' => 'کل کاربران',
         'count' => $usersCount,
         'description' => 'کاربران ثبت‌شده',
         'type' => 'کاربران',
         'icon' => 'fa-users',
         'color' => 'indigo',
     ],
     [
         'title' => 'دوره‌های منتشرشده',
         'count' => $coursesCount,
         'description' => 'دوره‌های قابل مشاهده در سایت',
         'type' => 'آموزش',
         'icon' => 'fa-book-open',
         'color' => 'emerald',
     ],
     [
         'title' => 'دسته‌بندی‌ها',
         'count' => $categoriesCount,
         'description' => 'دسته‌بندی دوره‌ها',
         'type' => 'دسته‌ها',
         'icon' => 'fa-layer-group',
         'color' => 'amber',
     ],
     [
         'title' => 'ثبت‌نام‌ها',
         'count' => $enrollmentsCount,
         'description' => 'ثبت‌نام‌های انجام‌شده',
         'type' => 'ثبت‌نام',
         'icon' => 'fa-user-check',
         'color' => 'pink',
     ],
 ];
                @endphp

                @foreach($statistics as $stat)
                    <div class="dashboard-stat group min-w-0 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl sm:p-5">

                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-500">
                                    {{ $stat['title'] }}
                                </p>

                                <h3 class="mt-3 break-words text-2xl font-black text-gray-800 sm:text-3xl">
                                    {{ number_format($stat['count']) }}
                                </h3>
                            </div>

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-{{ $stat['color'] }}-50 text-{{ $stat['color'] }}-600 transition group-hover:rotate-6 group-hover:scale-110 sm:h-12 sm:w-12">
                                <i class="fas {{ $stat['icon'] }} text-lg sm:text-xl"></i>
                            </div>
                        </div>

                        <div class="mt-5 flex items-center justify-between gap-2 border-t border-gray-100 pt-4">
                        <span class="text-xs text-gray-400">
                            {{ $stat['description'] }}
                        </span>

                            <span class="text-xs font-bold text-{{ $stat['color'] }}-600">
                            {{ $stat['type'] }}
                        </span>
                        </div>

                    </div>
                @endforeach

            </div>
        </section>
        {{-- Enrollment Chart --}}
        <section class="min-w-0 rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

            <div class="mb-5 flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-black text-gray-800">ثبت‌نام‌ها در ۱۰ روز اخیر</h2>
                    <p class="mt-1 text-xs text-gray-500">روزهای بدون ثبت‌نام هم نمایش داده می‌شوند.</p>
                </div>

                <span class="text-sm text-gray-500">
                    جمع:
                    <strong class="text-indigo-600">{{ number_format($enrollmentChart['total']) }}</strong>
                </span>
            </div>

            <div class="overflow-x-auto">
                <div class="flex min-w-[480px] items-end gap-2">
                    @foreach($enrollmentChart['points'] as $point)
                        <div class="flex flex-1 flex-col items-center justify-end gap-1">
                            <span class="text-xs font-bold text-indigo-600">{{ $point['count'] }}</span>

                            <div class="w-full rounded-t-lg {{ $point['count'] > 0 ? 'bg-indigo-500' : 'bg-gray-200' }}"
                                 style="height: {{ $point['bar'] }}px"
                                 title="{{ $point['label'] }}: {{ $point['count'] }} ثبت‌نام"></div>

                            <span class="text-[10px] text-gray-400">{{ $point['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

        </section>
        {{-- Details and Revenue --}}
        <section class="grid min-w-0 grid-cols-1 gap-5 xl:grid-cols-3">

            <div class="min-w-0 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm sm:p-6 xl:col-span-2">

                <div class="mb-6 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="font-black text-gray-800">جزئیات آکادمی</h2>
                        <p class="mt-1 text-xs text-gray-400">اطلاعات تکمیلی سیستم</p>
                    </div>

                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    @php
                        $details = [
                            ['title' => 'جلسات آموزشی', 'count' => $sessionsCount, 'icon' => 'fa-video', 'color' => 'indigo'],
                            ['title' => 'ثبت‌نام‌ها', 'count' => $enrollmentsCount, 'icon' => 'fa-user-check', 'color' => 'emerald'],
                            ['title' => 'مدرسان', 'count' => $mentorsCount, 'icon' => 'fa-chalkboard-teacher', 'color' => 'amber'],
                            ['title' => 'دانشجویان', 'count' => $studentsCount, 'icon' => 'fa-user-graduate', 'color' => 'pink'],
                        ];
                    @endphp

                    @foreach($details as $detail)
                        <div class="rounded-2xl bg-gray-50 p-4 transition hover:bg-gray-100 sm:p-5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-sm text-gray-500">{{ $detail['title'] }}</span>
                                <i class="fas {{ $detail['icon'] }} text-{{ $detail['color'] }}-500"></i>
                            </div>

                            <p class="mt-3 text-2xl font-black text-gray-800">
                                {{ number_format($detail['count']) }}
                            </p>
                        </div>
                    @endforeach

                </div>
            </div>

            {{-- Revenue Card --}}
            <div class="relative min-w-0 overflow-hidden rounded-2xl bg-gradient-to-br from-violet-700 via-indigo-700 to-indigo-950 p-5 text-white shadow-lg sm:p-6">

                <div class="absolute -left-10 -top-10 h-40 w-40 rounded-full bg-white/10 blur-2xl"></div>

                <div class="relative">

                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm text-indigo-100">درآمد کل سفارش‌ها</p>
                            <h2 class="mt-2 text-xl font-black sm:text-2xl">گزارش مالی</h2>
                        </div>

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white/15">
                            <i class="fas fa-wallet text-xl"></i>
                        </div>
                    </div>

                    <div class="mt-10">
                        <p class="text-sm text-indigo-100">مجموع مبلغ سفارش‌ها</p>

                        <p class="mt-3 break-words text-2xl font-black leading-relaxed sm:text-3xl">
                            {{ number_format($totalRevenue) }}
                        </p>

                        <span class="text-sm text-indigo-100">تومان</span>
                    </div>

                    <div class="mt-8 border-t border-white/20 pt-5">
                        <div class="flex items-center justify-between gap-2 text-xs text-indigo-100">
                            <span>تعداد سفارش‌ها</span>
                            <span>{{ number_format($ordersCount) }}</span>
                        </div>

                        <div class="mt-4 flex items-center justify-between gap-2 text-xs text-indigo-100">
                            <span>آخرین بروزرسانی</span>
                            <span>{{ now()->format('H:i') }}</span>
                        </div>
                    </div>

                </div>
            </div>

        </section>
        {{-- Latest Courses --}}
        <section class="min-w-0 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

            <div class="flex items-center justify-between gap-3 border-b border-gray-100 p-5">
                <h2 class="text-lg font-black text-gray-800">آخرین دوره‌ها</h2>

                <a href="{{ route('admin.courses.index') }}"
                   class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                    مشاهده همه
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-right">
                    <thead class="bg-gray-50 text-sm text-gray-600">
                    <tr>
                        <th class="p-4">عنوان</th>
                        <th class="p-4">دسته‌بندی</th>
                        <th class="p-4">مدرس</th>
                        <th class="p-4">وضعیت</th>
                        <th class="p-4">تاریخ</th>
                        <th class="p-4"></th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($latestCourses as $course)
                        <tr class="border-t border-gray-100 text-sm">
                            <td class="p-4 font-medium text-gray-800">{{ $course->title }}</td>
                            <td class="p-4 text-gray-600">{{ $course->category?->title ?? '—' }}</td>
                            <td class="p-4 text-gray-600">
                                {{ $course->teacher ? $course->teacher->first_name . ' ' . $course->teacher->last_name : '—' }}
                            </td>
                            <td class="p-4">
                                <span class="rounded-lg px-2 py-1 text-xs
                                    {{ $course->status->value === 'published' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                    {{ $course->status->label() }}
                                </span>
                            </td>
                            <td class="p-4 text-gray-500">{{ $course->created_at?->format('Y/m/d') }}</td>
                            <td class="p-4">
                                <a href="{{ route('admin.courses.edit', $course) }}" class="text-indigo-600">ویرایش</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-500">هنوز دوره‌ای ثبت نشده است.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Latest Orders --}}
        <section class="min-w-0 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

            <div class="flex flex-col gap-3 border-b border-gray-100 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">

                <div>
                    <h2 class="font-black text-gray-800">آخرین سفارش‌ها</h2>
                    <p class="mt-1 text-xs text-gray-400">
                        آخرین تراکنش‌های ثبت‌شده در دورنیکا
                    </p>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-xl bg-indigo-50 px-4 py-2 text-xs font-bold text-indigo-600">
                <i class="fas fa-shopping-cart"></i>
                {{ number_format($ordersCount) }} سفارش
            </span>

            </div>

            <div class="w-full overflow-x-auto">

                <table class="w-full min-w-[700px] text-right text-sm">

                    <thead class="bg-gray-50 text-xs font-bold text-gray-500">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-4">شناسه</th>
                        <th class="whitespace-nowrap px-5 py-4">کاربر</th>
                        <th class="whitespace-nowrap px-5 py-4">دوره</th>
                        <th class="whitespace-nowrap px-5 py-4">مبلغ</th>
                        <th class="whitespace-nowrap px-5 py-4">وضعیت</th>
                        <th class="whitespace-nowrap px-5 py-4">تاریخ</th>
                    </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                    @forelse($latestOrders as $order)

                        @php
                            $userName = $order->user?->name
                                ?? trim(($order->user?->first_name ?? '') . ' ' . ($order->user?->last_name ?? ''));
                        @endphp

                        <tr class="transition hover:bg-indigo-50/50">

                            <td class="whitespace-nowrap px-5 py-4 font-bold text-gray-700">
                                #{{ $order->id }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600">
                                        <i class="fas fa-user"></i>
                                    </div>

                                    <span class="whitespace-nowrap font-semibold text-gray-700">
                                        {{ $userName ?: 'کاربر حذف‌شده' }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-600">
                                {{ $order->course?->title ?? 'دوره حذف‌شده' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-bold text-gray-800">
                                {{ number_format($order->amount) }}
                                <span class="text-xs font-normal text-gray-400">تومان</span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @if($order->status === 'completed')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                        <i class="fas fa-check-circle"></i>
                                        تکمیل‌شده
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-amber-100 px-3 py-1.5 text-xs font-bold text-amber-700">
                                        {{ $order->status }}
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-xs text-gray-500">
                                {{ $order->created_at?->format('Y/m/d') ?? '—' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">

                                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400">
                                    <i class="fas fa-inbox text-2xl"></i>
                                </div>

                                <p class="font-semibold text-gray-600">
                                    هنوز سفارشی ثبت نشده است.
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    سفارش‌های جدید در این بخش نمایش داده می‌شوند.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            <div class="border-t border-gray-100 bg-gray-50/70 px-5 py-4">
                <p class="text-xs text-gray-400">
                    نمایش آخرین ۶ سفارش ثبت‌شده
                </p>
            </div>

        </section>

    </div>

@endsection

@push('styles')
    <style>
        .dashboard-stat {
            animation: dashboardFadeUp .5s ease both;
        }

        .dashboard-stat:nth-child(2) {
            animation-delay: .08s;
        }

        .dashboard-stat:nth-child(3) {
            animation-delay: .16s;
        }

        .dashboard-stat:nth-child(4) {
            animation-delay: .24s;
        }

        @keyframes dashboardFadeUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .dashboard-stat {
                animation: none;
                transition: none;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const clock = document.getElementById('dashboardClock');

            if (!clock) return;

            function updateClock() {
                clock.textContent = new Intl.DateTimeFormat('fa-IR', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                }).format(new Date());
            }

            updateClock();
            setInterval(updateClock, 1000);
        });
    </script>
@endpush
