@extends('layouts.admin')

@section('title', 'ایجاد دسته‌بندی')

@section('content')
    <div class="max-w-xl bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">ایجاد دسته‌بندی جدید</h2>

        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            @include('admin.categories._form')
        </form>
    </div>
@endsection
