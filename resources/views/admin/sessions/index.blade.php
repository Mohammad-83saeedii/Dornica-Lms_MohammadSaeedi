@extends('layouts.admin')

@section('title', 'جلسات دوره')

@section('content')
    @php
        // پیام تأیید حذف جلسه؛ اگر دوره ثبت‌نام دارد، هشدار می‌دهد
        $deleteMessage = $enrollmentsCount > 0
            ? 'این دوره ' . $enrollmentsCount . ' ثبت‌نام دارد و حذف این جلسه برای آن‌ها هم اعمال می‌شود. ادامه می‌دهید؟'
            : 'این جلسه حذف شود؟';
    @endphp

    <div class="space-y-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">جلسات دوره</h2>
                <p class="text-sm text-gray-500 mt-1">{{ $course->title }}</p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('admin.courses.index') }}" class="px-5 py-3 rounded-xl border border-gray-200 text-gray-600">دوره‌ها</a>
                <a href="{{ route('admin.courses.sessions.create', $course) }}"
                   class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-xl">ایجاد جلسه</a>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-50 text-sm text-gray-600">
                <tr>
                    <th class="p-4">ترتیب</th>
                    <th class="p-4">عنوان</th>
                    <th class="p-4">پیش‌نمایش</th>
                    <th class="p-4">ویدیو</th>
                    <th class="p-4">عملیات</th>
                </tr>
                </thead>
                <tbody>
                @forelse($sessions as $session)
                    <tr class="border-t border-gray-100 text-sm">
                        <td class="p-4">{{ $session->session_order }}</td>
                        <td class="p-4">{{ $session->title }}</td>
                        <td class="p-4">
                            @if($session->is_free_preview)
                                <span class="rounded-lg bg-emerald-50 px-2 py-1 text-xs text-emerald-600">رایگان</span>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="p-4">
                            @if($session->video_url)
                                <a href="{{ $session->video_url }}" target="_blank" rel="noopener" class="text-indigo-600">لینک</a>
                            @endif
                        </td>
                        <td class="p-4 flex gap-3">
                            <a href="{{ route('courses.session', [$course->slug, $session->id]) }}"
                               target="_blank"
                               rel="noopener"
                               class="text-emerald-600">مشاهده</a>

                            <a href="{{ route('admin.courses.sessions.edit', [$course, $session]) }}" class="text-indigo-600">ویرایش</a>

                            <form method="POST" action="{{ route('admin.courses.sessions.destroy', [$course, $session]) }}"
                                  onsubmit="return confirm({{ Js::from($deleteMessage) }})">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600">حذف</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-gray-500">این دوره هنوز جلسه‌ای ندارد.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
