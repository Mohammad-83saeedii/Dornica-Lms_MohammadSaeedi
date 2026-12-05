{{-- resources/views/layouts/app.blade.php --}}
    <!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'دورنیکا | آکادمی آنلاین')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        @import url('https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css');
        body { font-family: 'Vazirmatn', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .course-card:hover { transform: translateY(-5px); }
        .course-card { transition: all 0.3s ease; }
        .swiper-button-next, .swiper-button-prev {
            color: white !important;
            background: rgba(0,0,0,0.3);
            padding: 20px;
            border-radius: 50%;
            width: 40px !important;
            height: 40px !important;
        }
        .swiper-pagination-bullet-active {
            background: white !important;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

{{-- 🟦 Header --}}
<header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="container mx-auto px-4 py-3 flex justify-between items-center">
        {{-- لوگو --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-2xl font-bold text-indigo-600">
            <i class="fas fa-graduation-cap"></i>
            <span>دورنیکا</span>
        </a>

        {{-- منوی دسکتاپ --}}
        <nav class="hidden md:flex items-center gap-6">
            <a href="{{ route('home') }}" class="text-gray-700 hover:text-indigo-600 transition">خانه</a>
            <a href="{{ route('courses.index') }}" class="text-gray-700 hover:text-indigo-600 transition">دوره‌ها</a>

            @auth
                <a href="{{ route('my-courses.index') }}" class="text-gray-700 hover:text-indigo-600 transition">دوره‌های من</a>
                <a href="{{ route('orders.index') }}" class="text-gray-700 hover:text-indigo-600 transition">سفارش‌ها</a>

                @if(auth()->user()->isAdminOrSuperAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-indigo-600 transition">پنل مدیریت</a>
                @endif

                @if(auth()->user()->isMentor())
                    <a href="{{ route('mentor.dashboard') }}" class="text-gray-700 hover:text-indigo-600 transition">پنل مدرس</a>
                @endif
            @endauth
        </nav>

        {{-- دکمه‌های ورود/ثبت‌نام --}}
        <div class="hidden md:flex items-center gap-3">
            @auth
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 text-gray-700 hover:text-indigo-600">
                    <i class="fas fa-user-circle text-xl"></i>
                    <span>{{ auth()->user()->first_name }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-600 hover:text-red-700 text-sm">
                        <i class="fas fa-sign-out-alt"></i> خروج
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600 px-3 py-1">ورود</a>
                <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">ثبت‌نام</a>
            @endauth
        </div>

        {{-- منوی موبایل --}}
        <button id="mobile-menu-btn" class="md:hidden text-gray-700">
            <i class="fas fa-bars text-2xl"></i>
        </button>
    </div>

    {{-- منوی موبایل --}}
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
        <div class="container mx-auto px-4 py-3 flex flex-col gap-3">
            <a href="{{ route('home') }}" class="text-gray-700 py-2">خانه</a>
            <a href="{{ route('courses.index') }}" class="text-gray-700 py-2">دوره‌ها</a>
            @auth
                <a href="{{ route('my-courses.index') }}" class="text-gray-700 py-2">دوره‌های من</a>
                <a href="{{ route('orders.index') }}" class="text-gray-700 py-2">سفارش‌ها</a>
                <a href="{{ route('profile.edit') }}" class="text-gray-700 py-2">پروفایل</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-600 py-2">خروج</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-gray-700 py-2">ورود</a>
                <a href="{{ route('register') }}" class="text-indigo-600 py-2">ثبت‌نام</a>
            @endauth
        </div>
    </div>
</header>

{{-- 📢 پیام‌ها --}}
@if(session('success') || session('error'))
    <div class="container mx-auto px-4 mt-4">
        @if(session('success'))
            <div class="bg-green-100 border-r-4 border-green-500 text-green-800 p-3 rounded mb-2">
                <i class="fas fa-check-circle ml-2"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border-r-4 border-red-500 text-red-800 p-3 rounded mb-2">
                <i class="fas fa-exclamation-circle ml-2"></i> {{ session('error') }}
            </div>
        @endif
    </div>
@endif

{{-- 🟩 محتوا --}}
<main class="flex-1">
    @yield('content')
</main>

{{-- 🟪 Footer --}}
<footer class="gradient-bg text-white mt-12">
    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="text-xl font-bold mb-3"><i class="fas fa-graduation-cap"></i> دورنیکا</h3>
                <p class="text-gray-100 text-sm">آکادمی آنلاین آموزش‌های تخصصی — یادگیری بدون مرز.</p>
            </div>
            <div>
                <h4 class="font-bold mb-3">لینک‌های سریع</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:underline">خانه</a></li>
                    <li><a href="{{ route('courses.index') }}" class="hover:underline">دوره‌ها</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold mb-3">ارتباط با ما</h4>
                <p class="text-sm">ایمیل: info@dornica.test</p>
                <p class="text-sm">تلفن: ۰۲۱-۱۲۳۴۵۶۷۸</p>
            </div>
        </div>
        <div class="border-t border-white/20 mt-6 pt-4 text-center text-sm">
            © {{ date('Y') }} دورنیکا — تمامی حقوق محفوظ است.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    // منوی موبایل
    document.getElementById('mobile-menu-btn')?.addEventListener('click', () => {
        document.getElementById('mobile-menu')?.classList.toggle('hidden');

    });
</script>
@stack('scripts')
</body>
</html>
