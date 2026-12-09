<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'درنیکا | آکادمی آنلاین')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        @import url('https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css');

        body {
            font-family: 'Vazirmatn', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .course-card:hover {
            transform: translateY(-5px);
        }

        .course-card {
            transition: all 0.3s ease;
        }

        .swiper-button-next,
        .swiper-button-prev {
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

        /* منوی موبایل */
        .mobile-menu-panel {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            visibility: hidden;
            transform: translateY(-15px);
            transition:
                max-height 0.45s ease,
                opacity 0.3s ease,
                transform 0.4s ease,
                visibility 0.4s ease;
        }

        .mobile-menu-panel.is-open {
            max-height: 600px;
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        #mobile-menu-btn {
            transition: transform 0.3s ease, color 0.3s ease;
        }

        #mobile-menu-btn:active {
            transform: scale(0.9);
        }

        #mobile-menu-btn i {
            transition: transform 0.3s ease;
        }

        #mobile-menu-btn.active i {
            transform: rotate(90deg);
        }

        .mobile-menu-item {
            opacity: 0;
            transform: translateX(25px);
            transition:
                opacity 0.35s ease,
                transform 0.35s ease;
        }

        .mobile-menu-panel.is-open .mobile-menu-item {
            opacity: 1;
            transform: translateX(0);
        }
    </style>

    @stack('styles')
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">

<header class="bg-white shadow-sm sticky top-0 z-50">

    <div class="container mx-auto px-4 py-3 flex justify-between items-center">

        {{-- لوگو --}}
        <a href="{{ route('home') }}"
           class="flex items-center gap-2 text-2xl font-bold text-indigo-600">

            <i class="fas fa-graduation-cap"></i>
            <span>درنیکا</span>

        </a>


        {{-- منوی دسکتاپ --}}
        <nav class="hidden md:flex items-center gap-6">

            <a href="{{ route('home') }}"
               class="text-gray-700 hover:text-indigo-600 transition">
                خانه
            </a>

            <a href="{{ route('courses.index') }}"
               class="text-gray-700 hover:text-indigo-600 transition">
                دوره‌ها
            </a>


            @auth

                @if(auth()->user()->role?->name === 'user')

                    <a href="{{ route('dashboard') }}"
                       class="text-gray-700 hover:text-indigo-600 transition">
                        <i class="fas fa-th-large ml-1"></i>
                        داشبورد کاربری
                    </a>

                    <a href="{{ route('my-courses.index') }}"
                       class="text-gray-700 hover:text-indigo-600 transition">
                        دوره‌های من
                    </a>

                    <a href="{{ route('orders.index') }}"
                       class="text-gray-700 hover:text-indigo-600 transition">
                        سفارش‌های من
                    </a>

                @endif

            @endauth

        </nav>





        {{-- ورود و پروفایل --}}
        <div class="hidden md:flex items-center gap-3">

            @if(auth()->check())

                <div class="relative group">

                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center gap-3 rounded-full border border-gray-200 bg-white px-3 py-2 shadow-sm">

                        @if(auth()->user()->profile_photo)
                            <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                                 alt="عکس پروفایل"
                                 class="w-12 h-12 rounded-full object-cover border-2 border-indigo-100">
                        @else
                            <span class="w-12 h-12 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center">
                        <i class="fas fa-user text-xl"></i>
                    </span>
                        @endif

                        <span class="font-semibold text-gray-700">
                    {{ auth()->user()->first_name }}
                </span>

                        <i class="fas fa-chevron-down text-gray-400 text-sm"></i>
                    </a>

                    <div class="absolute left-0 top-full pt-2 w-48 hidden group-hover:block group-focus-within:block z-50">
                        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-2">

                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center gap-3 px-3 py-3 rounded-lg text-gray-700 hover:bg-indigo-50">
                                <i class="fas fa-user-edit"></i>
                                ویرایش پروفایل
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="flex w-full items-center gap-3 px-3 py-3 rounded-lg text-red-600 hover:bg-red-50">
                                    <i class="fas fa-sign-out-alt"></i>
                                    خروج از حساب
                                </button>
                            </form>

                        </div>
                    </div>

                </div>

            @else

                <a href="{{ route('login') }}" class="text-gray-700 px-3 py-1">
                    ورود
                </a>

                <a href="{{ route('register') }}"
                   class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                    ثبت‌نام
                </a>

            @endif

        </div>


        {{-- دکمه منوی موبایل --}}
        <button id="mobile-menu-btn"
                type="button"
                aria-label="باز کردن منو"
                aria-expanded="false"
                class="md:hidden flex h-10 w-10 items-center justify-center rounded-xl text-gray-700 hover:bg-indigo-50 hover:text-indigo-600">

            <i id="mobile-menu-icon" class="fas fa-bars text-xl"></i>

        </button>

    </div>


    {{-- منوی موبایل --}}
    <div id="mobile-menu"
         class="mobile-menu-panel md:hidden border-t border-gray-100 bg-white shadow-lg">

        <div class="container mx-auto flex flex-col gap-1 px-4 py-3">

            <a href="{{ route('home') }}"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-gray-700 transition hover:bg-indigo-50 hover:text-indigo-600">

                <i class="fas fa-home w-5 text-indigo-500"></i>
                خانه

            </a>

            <a href="{{ route('courses.index') }}"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-gray-700 transition hover:bg-indigo-50 hover:text-indigo-600">

                <i class="fas fa-book-open w-5 text-indigo-500"></i>
                دوره‌ها

            </a>


            @auth

                {{-- لینک‌های شخصی --}}
                @if(auth()->user()->role?->name === 'user')
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-gray-700 transition hover:bg-indigo-50 hover:text-indigo-600">

                        <i class="fas fa-th-large w-5 text-indigo-500"></i>
                        داشبورد کاربری

                    </a>

                    <a href="{{ route('my-courses.index') }}"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-gray-700 transition hover:bg-indigo-50 hover:text-indigo-600">

                        <i class="fas fa-graduation-cap w-5 text-indigo-500"></i>
                        دوره‌های من

                    </a>

                    <a href="{{ route('orders.index') }}"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-gray-700 transition hover:bg-indigo-50 hover:text-indigo-600">

                        <i class="fas fa-shopping-bag w-5 text-indigo-500"></i>
                        سفارش‌های من

                    </a>

                @endif





                <a href="{{ route('profile.edit') }}">پروفایل</a>


                <div class="my-2 border-t border-gray-100"></div>


                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-red-600 transition hover:bg-red-50">

                        <i class="fas fa-sign-out-alt w-5"></i>
                        خروج از حساب

                    </button>

                </form>

            @else

                <div class="my-2 border-t border-gray-100"></div>

                <a href="{{ route('login') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-gray-700 transition hover:bg-indigo-50">

                    <i class="fas fa-sign-in-alt w-5 text-indigo-500"></i>
                    ورود

                </a>

                <a href="{{ route('register') }}"
                   class="mt-1 flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 font-semibold text-white shadow-md transition hover:bg-indigo-700">

                    <i class="fas fa-user-plus"></i>
                    ثبت‌نام

                </a>

            @endauth

        </div>

    </div>

</header>


{{-- پیام‌ها --}}
@if(session('success') || session('error'))

    <div class="container mx-auto px-4 mt-4">

        @if(session('success'))

            <div class="bg-green-100 border-r-4 border-green-500 text-green-800 p-3 rounded mb-2">

                <i class="fas fa-check-circle ml-2"></i>
                {{ session('success') }}

            </div>

        @endif

        @if(session('error'))

            <div class="bg-red-100 border-r-4 border-red-500 text-red-800 p-3 rounded mb-2">

                <i class="fas fa-exclamation-circle ml-2"></i>
                {{ session('error') }}

            </div>

        @endif

    </div>

@endif


{{-- محتوای صفحات --}}
<main class="flex-1">

    @yield('content')

</main>


{{-- فوتر --}}
<footer class="gradient-bg text-white mt-12">

    <div class="container mx-auto px-4 py-8">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <div>

                <h3 class="text-xl font-bold mb-3">
                    <i class="fas fa-graduation-cap"></i>
                    درنیکا
                </h3>

                <p class="text-gray-100 text-sm">
                    آکادمی آنلاین آموزش‌های تخصصی — یادگیری بدون مرز.
                </p>

            </div>


            <div>

                <h4 class="font-bold mb-3">لینک‌های سریع</h4>

                <ul class="space-y-2 text-sm">

                    <li>
                        <a href="{{ route('home') }}" class="hover:underline">
                            خانه
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('courses.index') }}" class="hover:underline">
                            دوره‌ها
                        </a>
                    </li>

                </ul>

            </div>


            <div>

                <h4 class="font-bold mb-3">ارتباط با ما</h4>

                <p class="text-sm">ایمیل: info@dornica.test</p>
                <p class="text-sm">تلفن: ۰۲۱-۱۲۳۴۵۶۷۸</p>

            </div>

        </div>


        <div class="border-t border-white/20 mt-6 pt-4 text-center text-sm">

            © {{ date('Y') }} درنیکا — تمامی حقوق محفوظ است.

        </div>

    </div>

</footer>


<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>

    document.addEventListener('DOMContentLoaded', function () {

        const menuButton = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('mobile-menu-icon');

        if (!menuButton || !mobileMenu || !menuIcon) return;

        const menuItems = mobileMenu.querySelectorAll('a, form button');

        menuItems.forEach(function (item) {
            item.classList.add('mobile-menu-item');
            item.style.transitionDelay = '0s';
        });

        function openMenu() {

            mobileMenu.classList.add('is-open');
            menuButton.classList.add('active');

            menuIcon.classList.remove('fa-bars');
            menuIcon.classList.add('fa-xmark');

            menuButton.setAttribute('aria-expanded', 'true');
            menuButton.setAttribute('aria-label', 'بستن منو');

            menuItems.forEach(function (item, index) {
                item.style.transitionDelay = (index * 0.09) + 's';
            });
        }

        function closeMenu() {

            mobileMenu.classList.remove('is-open');
            menuButton.classList.remove('active');

            menuIcon.classList.remove('fa-xmark');
            menuIcon.classList.add('fa-bars');

            menuButton.setAttribute('aria-expanded', 'false');
            menuButton.setAttribute('aria-label', 'باز کردن منو');

            menuItems.forEach(function (item) {
                item.style.transitionDelay = '0s';
            });
        }

        menuButton.addEventListener('click', function () {

            if (mobileMenu.classList.contains('is-open')) {
                closeMenu();
            } else {
                openMenu();
            }

        });

        menuItems.forEach(function (item) {
            item.addEventListener('click', closeMenu);
        });

        window.addEventListener('resize', function () {

            if (window.innerWidth >= 768) {
                closeMenu();
            }

        });

    });

</script>

@stack('scripts')

</body>
</html>
