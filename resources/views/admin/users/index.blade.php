@extends('layouts.admin')

@section('title', 'مدیریت کاربران')

@section('content')
    <div class="space-y-6">
        <h2 class="text-2xl font-bold text-gray-800">کاربران</h2>

        <form method="GET" class="flex gap-3">
            <input type="text" name="q" value="{{ $search }}" placeholder="جستجو با نام یا ایمیل..."
                   class="flex-1 border border-gray-200 rounded-xl py-3 px-4 outline-none focus:border-indigo-500">
            <button class="bg-gray-800 text-white px-5 rounded-xl">جستجو</button>
        </form>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-50 text-sm text-gray-600">
                <tr>
                    <th class="p-4">نام</th>
                    <th class="p-4">ایمیل</th>
                    <th class="p-4">موبایل</th>
                    <th class="p-4">نقش</th>
                    <th class="p-4">سفارش‌ها</th>
                    <th class="p-4"></th>
                </tr>
                </thead>
                <tbody>
                @forelse($users as $user)
                    <tr class="border-t border-gray-100 text-sm">
                        <td class="p-4">{{ $user->first_name }} {{ $user->last_name }}</td>
                        <td class="p-4" dir="ltr">{{ $user->email }}</td>
                        <td class="p-4">{{ $user->mobile }}</td>
                        <td class="p-4">{{ $user->role?->display_name }}</td>
                        <td class="p-4">{{ $user->orders_count }}</td>
                        <td class="p-4">
                            <a href="{{ route('admin.users.show', $user) }}" class="text-indigo-600">مشاهده سفارش‌ها</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-6 text-center text-gray-500">کاربری یافت نشد.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $users->links() }}
    </div>
@endsection
