@extends('layouts.app')
@section('title', 'ورود')

@section('content')
    <div class="max-w-md mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">ورود</h1>

        <form method="POST" action="{{ route('login') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block mb-1">ایمیل</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded p-2">
                @error('email') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block mb-1">رمز عبور</label>
                <input type="password" name="password" class="w-full border rounded p-2">
                @error('password') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember"> مرا به خاطر بسپار
            </label>
            <button class="w-full bg-indigo-600 text-white rounded p-2 hover:bg-indigo-700">ورود</button>
        </form>

        <p class="mt-4 text-sm">
            حساب ندارید؟ <a href="{{ route('register') }}" class="text-indigo-600">ثبت‌نام</a>
        </p>
    </div>
@endsection
