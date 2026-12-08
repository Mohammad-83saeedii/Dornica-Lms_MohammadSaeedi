<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | درنیکا</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @import url('https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css');

        body {
            font-family: 'Vazirmatn', sans-serif;
        }
    </style>
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center p-6">

<div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center">

    <p class="text-6xl font-black text-indigo-600 mb-4">@yield('code')</p>

    <h1 class="text-xl font-bold text-gray-800 mb-3">@yield('heading')</h1>

    <p class="text-gray-500 leading-7 mb-6">@yield('message')</p>

    <div class="flex flex-wrap items-center justify-center gap-3">
        <a href="{{ url('/') }}"
           class="px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white transition">
            صفحه اصلی
        </a>

        <button type="button"
                onclick="history.back()"
                class="px-6 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 transition">
            بازگشت
        </button>
    </div>

</div>

</body>
</html>
