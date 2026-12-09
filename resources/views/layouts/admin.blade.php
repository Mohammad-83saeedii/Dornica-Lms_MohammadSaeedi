
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'پنل مدیریت') - درنیکا</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        @import url('https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css');

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Vazirmatn', sans-serif;
            margin: 0;
            overflow-x: hidden;
        }

        .sidebar-transition {
            transition: transform 0.3s ease, margin 0.3s ease;
        }

        .gradient-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        #sidebar {
            width: 256px;
            transform: translateX(0);
        }

        #main-content {
            margin-right: 256px;
            min-width: 0;
            width: calc(100% - 256px);
        }

        #overlay {
            display: none;
        }

        nav::-webkit-scrollbar {
            width: 4px;
        }

        nav::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 4px;
        }

        @media (max-width: 767px) {
            #sidebar {
                transform: translateX(100%);
                right: 0;
                z-index: 50;
            }

            #sidebar.mobile-open {
                transform: translateX(0);
            }

            #main-content {
                margin-right: 0 !important;
                width: 100% !important;
            }

            #overlay.active {
                display: block;
            }

            #main-content main {
                padding: 14px !important;
            }

            #main-content header {
                padding-right: 14px !important;
                padding-left: 14px !important;
            }

            .messages-container {
                padding-right: 14px !important;
                padding-left: 14px !important;
            }
        }

        @media (min-width: 768px) {
            #sidebar.desktop-hidden {
                transform: translateX(100%);
            }

            #main-content.sidebar-expanded {
                margin-right: 0;
                width: 100%;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="min-h-screen bg-gray-100">

{{-- Sidebar --}}
<aside id="sidebar"
       class="fixed top-0 right-0 z-50 flex h-screen flex-col bg-indigo-900 text-white shadow-xl sidebar-transition">

    {{-- Logo --}}
    <div class="flex h-16 shrink-0 items-center justify-center border-b border-indigo-800">
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-2 text-xl font-bold">

            <i class="fas fa-graduation-cap text-2xl"></i>
            <span>درنیکا</span>

        </a>
    </div>


    {{-- Navigation --}}
    @php
        $isSuperAdmin = auth('admin')->user()->isSuperAdmin();
        $isContentAdmin = auth('admin')->user()->isAdmin();
    @endphp

    <nav class="flex-1 space-y-1 overflow-y-auto p-3">

        {{-- داشبورد: فقط مدیرکل --}}
        @if($isSuperAdmin)
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 rounded-lg px-4 py-3 transition hover:bg-indigo-800 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-700' : '' }}">
                <i class="fas fa-home w-5"></i>
                <span>داشبورد</span>
            </a>
        @endif

        {{-- دسته‌بندی‌ها: مدیرکل و مدیر محتوا --}}
        @if($isSuperAdmin || $isContentAdmin)
            @if(Route::has('admin.categories.index'))
                <a href="{{ route('admin.categories.index') }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 transition hover:bg-indigo-800 {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-700' : '' }}">
                    <i class="fas fa-layer-group w-5"></i>
                    <span>دسته‌بندی‌ها</span>
                </a>
            @endif

                {{-- دوره‌ها --}}
                @if(Route::has('admin.courses.index'))
                    <a href="{{ route('admin.courses.index') }}"
                       class="flex items-center gap-3 rounded-lg px-4 py-3 transition hover:bg-indigo-800 {{ request()->routeIs('admin.courses.*') ? 'bg-indigo-700' : '' }}">
                        <i class="fas fa-book w-5"></i>
                        <span>دوره‌ها</span>
                    </a>
                @endif
        @endif

        {{-- کاربران و سفارش‌ها: فقط مدیرکل --}}
        @if($isSuperAdmin)

            @if(Route::has('admin.users.index'))
                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 transition hover:bg-indigo-800 {{ request()->routeIs('admin.users.*') ? 'bg-indigo-700' : '' }}">
                    <i class="fas fa-users w-5"></i>
                    <span>کاربران</span>
                </a>
            @endif

            @if(Route::has('admin.orders.index'))
                <a href="{{ route('admin.orders.index') }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-3 transition hover:bg-indigo-800 {{ request()->routeIs('admin.orders.*') ? 'bg-indigo-700' : '' }}">
                    <i class="fas fa-shopping-cart w-5"></i>
                    <span>سفارش‌ها</span>
                </a>
            @endif

        @endif

        <hr class="my-2 border-indigo-800">

        {{-- مشاهده سایت --}}
        <a href="{{ route('home') }}"
           class="flex items-center gap-3 rounded-lg px-4 py-3 transition hover:bg-indigo-800">
            <i class="fas fa-globe w-5"></i>
            <span>مشاهده سایت</span>
        </a>

        {{-- خروج --}}
        <form method="POST" action="{{ route('admin.logout')}}">
            @csrf
            <button type="submit"
                    class="flex w-full items-center gap-3 rounded-lg px-4 py-3 text-right transition hover:bg-red-700">
                <i class="fas fa-sign-out-alt w-5"></i>
                <span>خروج</span>
            </button>
        </form>

    </nav>

</aside>


{{-- Mobile Overlay --}}
<div id="overlay"
     class="fixed inset-0 z-40 hidden bg-black/50 backdrop-blur-sm">
</div>


{{-- Main Content --}}
<div id="main-content" class="flex min-h-screen min-w-0 flex-col sidebar-transition">

    {{-- Header --}}
    <header class="sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between bg-white px-4 shadow-sm sm:px-6">

        <div class="flex min-w-0 items-center gap-3 sm:gap-4">

            <button id="toggle-sidebar"
                    type="button"
                    aria-label="باز کردن منو"
                    aria-expanded="false"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-gray-600 transition hover:bg-indigo-50 hover:text-indigo-600">

                <i class="fas fa-bars text-xl"></i>

            </button>

            <h1 class="truncate text-base font-bold text-gray-800 sm:text-lg">
                @yield('title', 'داشبورد')
            </h1>

        </div>

        <div class="flex shrink-0 items-center gap-2 sm:gap-4">

            @auth('admin')
                <span class="hidden items-center gap-1 text-sm text-gray-600 sm:flex">
                        <i class="fas fa-user-circle text-lg text-indigo-600"></i>

                       {{ auth('admin')->user()->first_name }}
                    </span>
            @endauth

        </div>

    </header>


    {{-- Messages --}}
    <div class="messages-container px-4 pt-4 sm:px-6">

        @if(session('success'))
            <div class="mb-3 flex items-center gap-2 rounded-lg border-r-4 border-green-500 bg-green-100 p-3 text-green-800">

                <i class="fas fa-check-circle"></i>
                {{ session('success') }}

            </div>
        @endif

        @if(session('error'))
            <div class="mb-3 flex items-center gap-2 rounded-lg border-r-4 border-red-500 bg-red-100 p-3 text-red-800">

                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}

            </div>
        @endif

        @if($errors->any())
            <div class="mb-3 rounded-lg border-r-4 border-red-500 bg-red-100 p-3 text-red-800">

                <ul class="list-inside list-disc text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

    </div>


    {{-- Page Content --}}
    <main class="min-w-0 flex-1 p-4 sm:p-6">
        @yield('content')
    </main>


    {{-- Footer --}}
    <footer class="shrink-0 border-t bg-white px-4 py-3 text-center text-sm text-gray-500">

        © {{ date('Y') }} درنیکا — پنل مدیریت

    </footer>

</div>


{{-- Sidebar Script --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('main-content');
        const toggleBtn = document.getElementById('toggle-sidebar');
        const overlay = document.getElementById('overlay');

        let desktopCollapsed = false;

        function isMobile() {
            return window.innerWidth < 768;
        }

        function openMobileSidebar() {
            sidebar.classList.add('mobile-open');
            overlay.classList.add('active');
            toggleBtn.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileSidebar() {
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('active');
            toggleBtn.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        }

        function toggleDesktopSidebar() {
            desktopCollapsed = !desktopCollapsed;

            sidebar.classList.toggle('desktop-hidden', desktopCollapsed);
            mainContent.classList.toggle('sidebar-expanded', desktopCollapsed);
        }

        toggleBtn.addEventListener('click', function () {

            if (isMobile()) {
                if (sidebar.classList.contains('mobile-open')) {
                    closeMobileSidebar();
                } else {
                    openMobileSidebar();
                }
            } else {
                toggleDesktopSidebar();
            }

        });

        overlay.addEventListener('click', closeMobileSidebar);

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeMobileSidebar();
            }
        });

        window.addEventListener('resize', function () {

            if (!isMobile()) {
                closeMobileSidebar();
            } else {
                sidebar.classList.remove('desktop-hidden');
                mainContent.classList.remove('sidebar-expanded');
                desktopCollapsed = false;
            }

        });

    });
</script>

@stack('scripts')

</body>
</html>
