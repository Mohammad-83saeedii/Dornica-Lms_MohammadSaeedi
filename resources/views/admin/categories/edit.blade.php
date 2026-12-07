@extends('layouts.admin')

@section('title', 'ویرایش دسته‌بندی')

@section('content')
    <div class="max-w-xl bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">ویرایش دسته‌بندی</h2>

        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')
            @include('admin.categories._form')
        </form>
    </div>
@endsection
