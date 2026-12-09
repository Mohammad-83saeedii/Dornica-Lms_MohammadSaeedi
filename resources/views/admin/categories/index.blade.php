@extends('layouts.admin')

@section('title', 'مدیریت دسته‌بندی‌ها')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-2xl font-bold text-gray-800">دسته‌بندی‌ها</h2>

            <a href="{{ route('admin.categories.create') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-xl transition">
                ایجاد دسته‌بندی
            </a>
        </div>

        <form method="GET" class="flex gap-3">
            <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="جستجوی عنوان..."
                   class="flex-1 border border-gray-200 rounded-xl py-3 px-4 outline-none focus:border-indigo-500">
            <button class="bg-gray-800 text-white px-5 rounded-xl">جستجو</button>
        </form>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-50 text-sm text-gray-600">
                <tr>
                    <th class="p-4">عنوان</th>
                    <th class="p-4">نامک</th>
                    <th class="p-4">تعداد دوره</th>
                    <th class="p-4">عملیات</th>
                </tr>
                </thead>
                <tbody>
                @forelse($categories as $category)
                    <tr class="border-t border-gray-100">
                        <td class="p-4">{{ $category->title }}</td>
                        <td class="p-4" dir="ltr">{{ $category->slug }}</td>
                        <td class="p-4">{{ $category->courses_count }}</td>
                        <td class="p-4 flex gap-3">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-indigo-600">ویرایش</a>

                            @if($category->courses_count > 0)
                                <button type="button" disabled
                                        class="text-red-300 opacity-60 cursor-not-allowed"
                                        title="این دسته‌بندی دارای دوره است و قابل حذف نیست">
                                    حذف
                                </button>
                                {{-- tooltip با group-hover مثل صفحهٔ دوره‌ها --}}
                            @else
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                      onsubmit="return confirm('این دسته‌بندی حذف شود؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">حذف</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-6 text-center text-gray-500">دسته‌بندی‌ای یافت نشد.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $categories->links() }}
    </div>
@endsection
