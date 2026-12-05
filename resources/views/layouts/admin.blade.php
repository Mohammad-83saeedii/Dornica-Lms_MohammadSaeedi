
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'پنل مدیریت') - دورنیکا</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        @import url('https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css');

        body {
            font-family: 'Vazirmatn', sans-serif;
        }

        .sidebar-transition {
            transition: all 0.3s ease;
        }

        .gradient-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        {
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        nav::-webkit-scrollbar {
            width: 4px;
        }

        nav::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
        }

        nav::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 4px;
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen">

{{-- Sidebar --}}
<aside id="sidebar"
       class="fixed top-0 right-0 h-screen w-64 bg-indigo-900 text-white z-40 sidebar-transition">

    <div class="flex items-center justify-center h-16 border-b border-indigo-800">
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-2 text-xl font-bold">
            <i class="fas fa-graduation-cap text-2xl"></i>
            <span>دورنیکا</span>
        </a>
    </div>

    <nav class="p-3 space-y-1 overflow-y-auto h-[calc(100vh-4rem)]">

        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-700' : '' }}">
            <i class="fas fa-home w-5"></i>
            <span>داشبورد</span>
        </a>

        @if(Route::has('admin.categories.index'))
            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('admin.categories.') ? 'bg-indigo-700' : '' }}">
                <i class="fas fa-layer-group w-5"></i>
                <span>دسته‌بندی‌ها</span>
            </a>
        @endif

        @if(Route::has('admin.courses.index'))
            <a href="{{ route('admin.courses.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('admin.courses.*') ? 'bg-indigo-700' : '' }}">
                <i class="fas fa-book w-5"></i>
                <span>دوره‌ها</span>
            </a>
        @endif

        @if(Route::has('admin.users.index'))
            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('admin.users.*') ? 'bg-indigo-700' : '' }}">
                <i class="fas fa-users w-5"></i>
                <span>کاربران</span>
            </a>
        @endif

        @if(Route::has('admin.orders.index'))
            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('admin.orders.*') ? 'bg-indigo-700' : '' }}">
                <i class="fas fa-shopping-cart w-5"></i>
                <span>سفارش‌ها</span>
            </a>
        @endif

        <hr class="border-indigo-800 my-2">

        <a href="{{ route('home') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition">
            <i class="fas fa-globe w-5"></i>
            <span>مشاهده سایت</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                    class="w-full fl

ex items-center gap-3 px-4 py-3 rounded-lg hover:bg-red-700 transition text-right">
                <i class="fas fa-sign-out-alt w-5"></i>
                <span>خروج</span>
            </button>
        </form>

    </nav>
</aside>

{{-- محتوای اصلی --}}
<div id="main-content" class="mr-64 sidebar-transition min-h-screen flex flex-col">

    {{-- هدر --}}
    <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6 sticky top-0 z-30">

        <div class="flex items-center gap-4">
            <button id="toggle-sidebar" class="text-gray-600 hover:text-indigo-600">
                <i class="fas fa-bars text-xl"></i>
            </button>

            <h1 class="text-lg font-bold text-gray-800">
                @yield('title', 'داشبورد')
            </h1>
        </div>

        <div class="flex items-center gap-4">
            @auth
                <span class="text-sm text-gray-600 hidden md:inline">
                    <i class="fas fa-user-circle text-lg text-indigo-600 ml-1"></i>
                    {{ auth()->user()->first_name }}
                    {{ auth()->user()->last_name }}
                </span>
            @endauth
        </div>

    </header>

    {{-- پیام‌ها --}}
    <div class="px-6 pt-4">

        @if(session('success'))
            <div class="bg-green-100 border-r-4 border-green-500 text-green-800 p-3 rounded mb-3 flex items-center gap-2">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-r-4 border-red-500 text-red-800 p-3 rounded mb-3 flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border-r-4 border-red-500 text-red-800 p-3 rounded mb-3">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

    </div>

    {{-- محتوا --}}
    <main class="flex-1 p-6">
        @yield('content')
    </main>

    {{-- فوتر --}}
    <footer class="bg-white border-t py-3 text-center text-sm text-gray-500">
        © {{ date('Y') }} دورنیکا — پنل مدیریت
    </footer>

</div>

{{-- Overlay موبایل --}}
<div id="overlay" class="fixed inset-0 bg-black/50 z-30 hidden md:hidden"></div>

<script>
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('main-content');
    const toggleBtn = document.getElementById('toggle-sidebar');
    const overlay = document.getElementById('overlay');

    let isCollapsed = false;

    function toggleSidebar() {
        if (window.innerWidth >= 768) {
            if (isCollapsed) {
                sidebar.classList.remove('-translate-x-full', 'md:-translate-x-0');
                sidebar.classList.remove('md:-mr-64');
                mainContent.classList.remove('md:mr-0');
                mainContent.classList.add('md:mr-64');
            } else {
                sidebar.classList.add('md:-mr-64');
                mainContent.classList.remove('md:mr-64');
                mainContent.classList.add('md:mr-0');
            }

            isCollapsed = !isCollapsed;
        } else {
            sidebar.classList.toggle('translate-x-full');
            overlay.classList.toggle('hidden');
        }
    }

    toggleBtn?.addEventListener('click', toggleSidebar);
    overlay?.addEventListener('click', toggleSidebar);

    if (window.innerWidth < 768) {
        sidebar.classList.add('translate-x-full');
    }
</script>

@stack('scripts')

</body>
</html>


<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'پنل مدیریت') - دورنیکا</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        @import url('https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css');

        body {
            font-family: 'Vazirmatn', sans-serif;
        }

        .sidebar-transition {
            transition: all 0.3s ease;
        }

        .gradient-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        {
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        nav::-webkit-scrollbar {
            width: 4px;
        }

        nav::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
        }

        nav::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 4px;
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen">

{{-- Sidebar --}}
<aside id="sidebar"
       class="fixed top-0 right-0 h-screen w-64 bg-indigo-900 text-white z-40 sidebar-transition">

    <div class="flex items-center justify-center h-16 border-b border-indigo-800">
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-2 text-xl font-bold">
            <i class="fas fa-graduation-cap text-2xl"></i>
            <span>دورنیکا</span>
        </a>
    </div>

    <nav class="p-3 space-y-1 overflow-y-auto h-[calc(100vh-4rem)]">

        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-700' : '' }}">
            <i class="fas fa-home w-5"></i>
            <span>داشبورد</span>
        </a>

        @if(Route::has('admin.categories.index'))
            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('admin.categories.') ? 'bg-indigo-700' : '' }}">
                <i class="fas fa-layer-group w-5"></i>
                <span>دسته‌بندی‌ها</span>
            </a>
        @endif

        @if(Route::has('admin.courses.index'))
            <a href="{{ route('admin.courses.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('admin.courses.*') ? 'bg-indigo-700' : '' }}">
                <i class="fas fa-book w-5"></i>
                <span>دوره‌ها</span>
            </a>
        @endif

        @if(Route::has('admin.users.index'))
            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('admin.users.*') ? 'bg-indigo-700' : '' }}">
                <i class="fas fa-users w-5"></i>
                <span>کاربران</span>
            </a>
        @endif

        @if(Route::has('admin.orders.index'))
            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('admin.orders.*') ? 'bg-indigo-700' : '' }}">
                <i class="fas fa-shopping-cart w-5"></i>
                <span>سفارش‌ها</span>
            </a>
        @endif

        <hr class="border-indigo-800 my-2">

        <a href="{{ route('home') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-indigo-800 transition">
            <i class="fas fa-globe w-5"></i>
            <span>مشاهده سایت</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                    class="w-full fl

ex items-center gap-3 px-4 py-3 rounded-lg hover:bg-red-700 transition text-right">
                <i class="fas fa-sign-out-alt w-5"></i>
                <span>خروج</span>
            </button>
        </form>

    </nav>
</aside>

{{-- محتوای اصلی --}}
<div id="main-content" class="mr-64 sidebar-transition min-h-screen flex flex-col">

    {{-- هدر --}}
    <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6 sticky top-0 z-30">

        <div class="flex items-center gap-4">
            <button id="toggle-sidebar" class="text-gray-600 hover:text-indigo-600">
                <i class="fas fa-bars text-xl"></i>
            </button>

            <h1 class="text-lg font-bold text-gray-800">
                @yield('title', 'داشبورد')
            </h1>
        </div>

        <div class="flex items-center gap-4">
            @auth
                <span class="text-sm text-gray-600 hidden md:inline">
                    <i class="fas fa-user-circle text-lg text-indigo-600 ml-1"></i>
                    {{ auth()->user()->first_name }}
                    {{ auth()->user()->last_name }}
                </span>
            @endauth
        </div>

    </header>

    {{-- پیام‌ها --}}
    <div class="px-6 pt-4">

        @if(session('success'))
            <div class="bg-green-100 border-r-4 border-green-500 text-green-800 p-3 rounded mb-3 flex items-center gap-2">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-r-4 border-red-500 text-red-800 p-3 rounded mb-3 flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border-r-4 border-red-500 text-red-800 p-3 rounded mb-3">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

    </div>

    {{-- محتوا --}}
    <main class="flex-1 p-6">
        @yield('content')
    </main>

    {{-- فوتر --}}
    <footer class="bg-white border-t py-3 text-center text-sm text-gray-500">
        © {{ date('Y') }} دورنیکا — پنل مدیریت
    </footer>

</div>

{{-- Overlay موبایل --}}
<div id="overlay" class="fixed inset-0 bg-black/50 z-30 hidden md:hidden"></div>

<script>
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('main-content');
    const toggleBtn = document.getElementById('toggle-sidebar');
    const overlay = document.getElementById('overlay');

    let isCollapsed = false;

    function toggleSidebar() {
        if (window.innerWidth >= 768) {
            if (isCollapsed) {
                sidebar.classList.remove('-translate-x-full', 'md:-translate-x-0');
                sidebar.classList.remove('md:-mr-64');
                mainContent.classList.remove('md:mr-0');
                mainContent.classList.add('md:mr-64');
            } else {
                sidebar.classList.add('md:-mr-64');
                mainContent.classList.remove('md:mr-64');
                mainContent.classList.add('md:mr-0');
            }

            isCollapsed = !isCollapsed;
        } else {
            sidebar.classList.toggle('translate-x-full');
            overlay.classList.toggle('hidden');
        }
    }

    toggleBtn?.addEventListener('click', toggleSidebar);
    overlay?.addEventListener('click', toggleSidebar);

    if (window.innerWidth < 768) {
        sidebar.classList.add('translate-x-full');
    }
</script>

@stack('scripts')

</body>
</html>

