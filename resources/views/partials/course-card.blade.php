{{-- resources/views/partials/course-card.blade.php --}}
<div class="course-card bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl">
    {{-- تصویر --}}
    <div class="relative">
        @if($course->image)
            <img src="{{ $course->image_url }}" alt="{{ $course->title }}" class="w-full h-48 object-cover">
        @else
            <div class="w-full h-48 gradient-bg flex items-center justify-center text-white text-4xl font-bold">
                {{ mb_substr($course->title, 0, 1) }}
            </div>
        @endif

        {{-- برچسب دسته --}}
        <span class="absolute top-3 right-3 bg-white/90 text-indigo-600 text-xs font-bold px-3 py-1 rounded-full">
            {{ $course->category->title }}
        </span>
    </div>

    <div class="p-5">
        <h3 class="text-lg font-bold text-gray-800 mb-2">{{ $course->title }}</h3>
        <p class="text-gray-600 text-sm mb-4 leading-relaxed">{{ \Illuminate\Support\Str::limit($course->short_description, 80) }}</p>

        {{-- اطلاعات مدرس --}}
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-4">
            <i class="fas fa-user-tie"></i>
            <span>{{ $course->teacher->first_name }} {{ $course->teacher->last_name }}</span>
        </div>

        <div class="flex justify-between items-center pt-3 border-t">
            <div class="flex items-center gap-1 text-sm text-gray-500">
                <i class="fas fa-user-graduate"></i>
                <span>{{ $course->enrollments_count ?? $course->enrollments()->count() }} دانشجو</span>
            </div>
            <a href="{{ route('courses.show', $course->slug) }}"
               class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700 transition">
                مشاهده دوره
            </a>
        </div>
    </div>
</div>
