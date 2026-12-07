@extends('layouts.admin')

@section('title', 'مدیریت سفارش‌ها')

@section('content')
    <div class="space-y-6">
        <h2 class="text-2xl font-bold text-gray-800">سفارش‌ها</h2>

        <form method="GET" class="flex gap-3">
            <input type="text" name="q" value="{{ $search }}" placeholder="جستجو با نام کاربر یا عنوان دوره..."
                   class="flex-1 border border-gray-200 rounded-xl py-3 px-4 outline-none focus:border-indigo-500">
            <button class="bg-gray-800 text-white px-5 rounded-xl">جستجو</button>
        </form>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-50 text-sm text-gray-600">
                <tr>
                    <th class="p-4">شناسه</th>
                    <th class="p-4">کاربر</th>
                    <th class="p-4">دوره</th>
                    <th class="p-4">مبلغ</th>
                    <th class="p-4">وضعیت</th>
                    <th class="p-4">تاریخ</th>
                </tr>
                </thead>
                <tbody>
                @forelse($orders as $order)
                    <tr class="border-t border-gray-100 text-sm">
                        <td class="p-4">{{ $order->id }}</td>
                        <td class="p-4">{{ $order->user?->first_name }} {{ $order->user?->last_name }}</td>
                        <td class="p-4">{{ $order->course?->title ?? '—' }}</td>
                        <td class="p-4">{{ number_format($order->amount) }} تومان</td>
                        <td class="p-4">{{ $order->status === 'completed' ? 'تکمیل‌شده' : $order->status }}</td>
                        <td class="p-4">{{ $order->created_at->format('Y/m/d') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-6 text-center text-gray-500">سفارشی یافت نشد.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $orders->links() }}
    </div>
@endsection
