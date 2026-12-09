@extends('layouts.app')
@section('title', 'پروفایل')

@section('content')
    <div class="max-w-lg mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">ویرایش پروفایل</h1>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-3">            @csrf
            @method('PUT')
            <div>
                <label class="block mb-2">عکس پروفایل</label>

                @if ($user->profile_photo)
                    <img
                        src="{{ asset('storage/' . $user->profile_photo) }}"
                        alt="عکس پروفایل"
                        class="w-24 h-24 rounded-full object-cover mb-3"
                    >
                @endif

                <input
                    type="file"
                    name="profile_photo"
                    accept="image/jpeg,image/png,image/webp"
                    class="w-full border rounded p-2"
                >

                @error('profile_photo')
                <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block mb-1">نام</label>
                <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" class="w-full border rounded p-2">
                @error('first_name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block mb-1">نام خانوادگی</label>
                <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" class="w-full border rounded p-2">
                @error('last_name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block mb-1">موبایل</label>
                <input type="text" name="mobile" value="{{ old('mobile', $user->mobile) }}" class="w-full border rounded p-2">
                @error('mobile') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <hr class="my-2">
            <p class="text-sm text-gray-500">اگر نمی‌خواهید رمز عبور تغییر کند، این بخش را خالی بگذارید.</p>

            <div>
                <label class="block mb-1">رمز فعلی (فقط برای تغییر رمز)</label>
                <input type="password" name="current_password" class="w-full border rounded p-2">
                @error('current_password') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block mb-1">رمز جدید</label>
                <input type="password" name="password" class="w-full border rounded p-2">
                @error('password') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block mb-1">تکرار رمز جدید</label>
                <input type="password" name="password_confirmation" class="w-full border rounded p-2">
            </div>

            <button class="w-full bg-indigo-600 text-white rounded p-2 hover:bg-indigo-700">ذخیره تغییرات</button>
        </form>
    </div>
@endsection
