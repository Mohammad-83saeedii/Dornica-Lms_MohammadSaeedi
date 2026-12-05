{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.admin')
@section('title', 'داشبورد')

@section('content')

    {{-- 🟦 کارت‌های آماری --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        <div class="bg-white rounded-xl shadow-sm p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-gray-500 text-sm mb-1">کاربران</p>
                <p class="text-3xl font-bold text-gray-800">{{ \App\Models\User::count() }}</p>
                <p class="text-xs text-green-600 mt-1"><i class="fas fa-arrow-up"></i> فعال</p>
            </div>
            <div class="bg-indigo-100 text-indigo-600 w-14 h-14 rounded-full flex items-center justify-center">
                <i class="fas fa-users text-2xl"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-gray-500 text-sm mb-1">دوره‌ها</p>
                <p class="text-3xl font-bold text-gray-800">{{ \App\Models\Course::count() }}</p>
                <p class="text-xs text-green-600 mt-1"><i class="fas fa-book"></i> منتشرشده</p>
            </div>
            <div class="bg-green-100 text-green-600 w-14 h-14 rounded-full flex items-center justify-center">
                <i class="fas fa-book text-2xl"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-gray-500 text-sm mb-1">دسته‌بندی‌ها</p>
                <p class="text-3xl font-bold text-gray-800">{{ \App\Models\Category::count() }}</p>
                <p class="text-xs text-yellow-600 mt-1"><i class="fas fa-layer-group"></i> فعال</p>
            </div>
            <div class="bg-yellow-100 text-yellow-600 w-14 h-14 rounded-full flex items-center justify-center">
                <i class="fas fa-layer-group text-2xl"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-gray-500 text-sm mb-1">سفارش‌ها</p>
                <p class="text-3xl font-bold text-gray-800">{{ \App\Models\Order::count() }}</p>
                <p class="text-xs text-pink-600 mt-1"><i class="fas fa-shopping-cart"></i> کل</p>
            </div>
            <div class="bg-pink-100 text-pink-600 w-14 h-14 rounded-full flex items-center justify-center">
                <i class="fas fa-shopping-cart text-2xl"></i>
            </div>
        </div>
    </div>

    {{-- 📊 آمار تفصیلی --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="font-bold text-gray-800 mb-4">آمار کلی</h3>
            <div class="grid grid-cols-2 gap-3">
                <div class="border rounded-lg p-3 text-center">
                    <p class="text-gray-500 text-xs mb-1">جلسات</p>
                    <p class="text-2xl font-bold">{{ \App\Models\CourseSession::count() }}</p>
                </div>
                <div class="border rounded-lg p-3 text-center">
                    <p class="text-gray-500 text-xs mb-1">ثبت‌نام‌ها</p>
                    <p class="text-2xl font-bold">{{ \App\Models\Enrollment::count() }}</p>
                </div>
                <div class="border rounded-lg p-3 text-center">
                    <p class="text-gray-500 text-xs mb-1">مدرسان</p>
                    <p class="text-2xl font-bold">{{ \App\Models\User::whereHas('role', fn($q) => $q->where('name', 'mentor'))->count() }}</p>
                </div>
                <div class="border rounded-lg p-3 text-center">
                    <p class="text-gray-500 text-xs mb-1">دانشجوها</p>
                    <p class="text-2xl font-bold">{{ \App\Models\User::whereHas('role', fn($q) => $q->where('name', 'student'))->count() }}</p>
                </div>
            </div>
        </div>

        <div class="gradient-card rounded-xl shadow-sm p-5 text-white">
            <h3 class="font-bold mb-4"><i class="fas fa-chart-line ml-1"></i> خلاصه</h3>
            <p class="text-3xl font-bold mb-2">{{ number_format(\App\Models\Order::sum('amount')) }} تومان</p>
            <p class="text-sm opacity-90">مجموع درآمد از سفارش‌ها</p>
            <hr class="border-white/30 my-3">
            <p class="text-sm"><i class="fas fa-clock ml-1"></i> آخرین بروزرسانی: {{ now()->format('Y/m/d H:i') }}</p>
        </div>
    </div>

    {{-- 📋 آخرین سفارش‌ها --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="p-4 border-b flex justify-between items-center">
            <h3 class="font-bold text-gray-800">آخرین سفارش‌ها</h3>
            <a href="#" class="text-sm text-indigo-600 hover:underline">مشاهده همه ←</a>
        </div>
        <table class="w-full text-right text-sm">
            <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="p-3">#</th>
                <th class="p-3">کاربر</th>
                <th class="p-3">دوره</th>
                <th class="p-3">مبلغ</th>
                <th class="p-3">وضعیت</th>
                <th class="p-3">تاریخ</th>
            </tr>
            </thead>
            <tbody>
            @forelse(\App\Models\Order::with(['user', 'course'])->latest()->take(5)->get() as $order)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-3">{{ $order->id }}</td>
                    <td class="p-3">{{ $order->user->first_name }} {{ $order->user->last_name }}</td>
                    <td class="p-3">{{ $order->course->title }}</td>
                    <td class="p-3">{{ number_format($order->amount) }} تومان</td>
                    <td class="p-3">
                        @if($order->status === 'completed')
                            <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">تکمیل‌شده</span>
                        @else
                            <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-1 rounded-full">{{ $order->status }}</span>
                        @endif
                    </td>
                    <td class="p-3 text-gray-500">{{ $order->created_at->format('Y/m/d') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-6 text-center text-gray-500">سفارشی ثبت نشده است.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
