@extends('layouts.app')
@section('title', 'سفارش‌های من')

@section('content')
    <h1 class="text-2xl font-bold mb-6">سفارش‌های من</h1>

    {{-- خلاصه سفارش‌ها --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded shadow p-4">
            <p class="text-sm text-gray-500">تعداد دوره‌های ثبت‌نام‌شده</p>
            <p class="text-2xl font-bold text-indigo-600">{{ number_format($summary['count']) }}</p>
        </div>

        <div class="bg-white rounded shadow p-4">
            <p class="text-sm text-gray-500">مجموع مبلغ سفارش‌ها</p>
            <p class="text-2xl font-bold text-indigo-600">{{ number_format($summary['total']) }} تومان</p>
        </div>
    </div>

    {{-- فهرست سفارش‌ها --}}
    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full text-right">
            <thead class="bg-gray-100">
            <tr>
                <th class="p-3">#</th>
                <th class="p-3">دوره</th>
                <th class="p-3">مبلغ</th>
                <th class="p-3">وضعیت</th>
                <th class="p-3">تاریخ</th>
            </tr>
            </thead>
            <tbody>
            @forelse($orders as $order)
                <tr class="border-t">
                    <td class="p-3">{{ $order->id }}</td>
                    <td class="p-3">{{ $order->course?->title ?? '—' }}</td>
                    <td class="p-3">{{ number_format($order->amount) }} تومان</td>
                    <td class="p-3">
                        @if($order->status === 'completed')
                            <span class="text-green-600 text-sm">تکمیل‌شده</span>
                        @else
                            <span class="text-yellow-600 text-sm">{{ $order->status }}</span>
                        @endif
                    </td>
                    <td class="p-3 text-sm text-gray-500">{{ $order->created_at?->format('Y/m/d') ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-6 text-center text-gray-500">سفارشی ثبت نشده است.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 flex justify-center">
        {{ $orders->links() }}
    </div>
@endsection
