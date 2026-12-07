@extends('layouts.admin')

@section('title', 'جزئیات کاربر')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $user->first_name }} {{ $user->last_name }}</h2>
                <p class="text-sm text-gray-500 mt-1" dir="ltr">{{ $user->email }} · {{ $user->mobile }}</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="px-5 py-3 rounded-xl border border-gray-200 text-gray-600">بازگشت</a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-50 text-sm text-gray-600">
                <tr>
                    <th class="p-4">شناسه</th>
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
                        <td class="p-4">{{ $order->course?->title ?? '—' }}</td>
                        <td class="p-4">{{ number_format($order->amount) }} تومان</td>
                        <td class="p-4">{{ $order->status === 'completed' ? 'تکمیل‌شده' : $order->status }}</td>
                        <td class="p-4">{{ $order->created_at->format('Y/m/d') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-gray-500">این کاربر سفارشی ندارد.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $orders->links() }}
    </div>
@endsection
