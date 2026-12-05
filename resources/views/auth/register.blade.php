@extends('layouts.app')
@section('title', 'ثبت‌نام')

@section('content')
    <div class="max-w-md mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">ثبت‌نام</h1>

        <form method="POST" action="{{ route('register') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block mb-1">نام</label>
                <input type="text" name="first_name" value="{{ old('first_name') }}" class="w-full border rounded p-2">
                @error('first_name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block mb-1">نام خانوادگی</label>
                <input type="text" name="last_name" value="{{ old('last_name') }}" class="w-full border rounded p-2">
                @error('last_name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block mb-1">ایمیل</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded p-2">
                @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block mb-1">موبایل</label>
                <input type="text" name="mobile" value="{{ old('mobile') }}" class="w-full border rounded p-2" placeholder="09xxxxxxxxx">
                @error('mobile') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block mb-1">رمز عبور</label>
                <input type="password" name="password" class="w-full border rounded p-2">
                @error('password') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block mb-1">تکرار رمز عبور</label>
                <input type="password" name="password_confirmation" class="w-full border rounded p-2">
            </div>
            <button class="w-full bg-indigo-600 text-white rounded p-2 hover:bg-indigo-700">ثبت‌نام</button>
        </form>

        <p class="mt-4 text-sm">
            قبلاً ثبت‌نام کرده‌اید؟ <a href="{{ route('login') }}" class="text-indigo-600">ورود</a>
        </p>
    </div>
@endsection
