@extends('layouts.admin')

@section('title', 'ویرایش جلسه')

@section('content')
    <div class="max-w-xl bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">ویرایش جلسه «{{ $session->title }}»</h2>

        <form method="POST" action="{{ route('admin.courses.sessions.update', [$course, $session]) }}">
            @csrf
            @method('PUT')
            @include('admin.sessions._form')
        </form>
    </div>
@endsection
