
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ورود مدیران | دورنیکا</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @import url('https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css');

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Vazirmatn', sans-serif;
            overflow: hidden;
        }

        /* Animated background */
        .background {
            background: linear-gradient(
                135deg,
                #0f172a,
                #312e81,
                #1e1b4b,
                #172554
            );
            background-size: 400% 400%;
            animation: gradientMove 14s ease infinite;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Floating light effects */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(2px);
            pointer-events: none;
            opacity: .35;
            animation: float 9s ease-in-out infinite;
            transition: transform .3s ease-out;
        }

        .orb-one {
            width: 300px;
            height: 300px;
            background: #818cf8;
            top: -100px;
            right: -80px;
        }

        .orb-two {
            width: 250px;
            height: 250px;
            background: #6366f1;
            bottom: -100px;
            left: -60px;
            animation-delay: 2s;
        }

        .orb-three {
            width: 120px;
            height: 120px;
            background: #a5b4fc;
            top: 55%;
            left: 15%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) scale(1);
            }
            50% {
                transform: translateY(-30px) scale(1.08);
            }
        }

        /* Login card */
        .login-card {
            opacity: 0;
            transform: translateY(35px) scale(.97);
            transition: opacity .8s ease, transform .8s ease;
        }

        .login-card.loaded {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        /* Inputs */
        .form-input {
            transition: all .3s ease;
        }

        .form-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, .13);
            transform: translateY(-2px);
        }

        /* Login button */
        .login-button {
            position: relative;
            overflow: hidden;
            transition: all .3s ease;
        }

        .login-button::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255,255,255,.25),
                transparent
            );
            transition: .6s;
        }

        .login-button:hover::before {
            left: 100%;
        }

        .login-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(79, 70, 229, .3);
        }

        .login-button:active {
            transform: scale(.98);
        }

        /* Decorative line */
        .decorative-line {
            width: 55px;
            height: 4px;
            background: linear-gradient(to left, #6366f1, #a5b4fc);
            border-radius: 20px;
            margin: 15px auto 0;
        }

        /* Message animation */
        .message {
            animation: messageEnter .5s ease both;
        }

        @keyframes messageEnter {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 25px;
            }
        }
    </style>
</head>

<body class="min-h-screen background flex items-center justify-center p-6">

<!-- Animated background -->
<div class="fixed inset-0 overflow-hidden pointer-events-none">
    <div class="orb orb-one"></div>
    <div class="orb orb-two"></div>
    <div class="orb orb-three"></div>

    <div class="absolute inset-0 opacity-10"
         style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 35px 35px;">
    </div>
</div>

<!-- Login card -->
<div class="login-card relative z-10 w-full max-w-md bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl p-8 border border-white/30">

    <div class="text-center mb-8">

        <div class="w-16 h-16 mx-auto mb-5 rounded-2xl bg-indigo-600 flex items-center justify-center shadow-lg shadow-indigo-200">
            <svg xmlns="http://www.w3.org/2000/svg"
                 width="32"
                 height="32"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="white"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round">
                <path d="M12 2 3 7v5c0 5 3.8 9.5 9 10 5.2-.5 9-5 9-10V7l-9-5Z"/>
                <path d="m9 12 2 2 4-4"/>
            </svg>
        </div>

        <h1 class="text-2xl font-black text-gray-800">
            ورود به پنل مدیریت
        </h1>

        <div class="decorative-line"></div>

        <p class="text-sm text-gray-500 mt-4">
            به فضای مدیریت آکادمی درنیکا خوش آمدید.
        </p>

        <p class="text-xs text-gray-400 mt-2">
            این صفحه فقط مخصوص مدیران است.
        </p>

    </div>

    @if(session('success'))
        <div class="message mb-5 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm p-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="message mb-5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm p-4">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST"
          action="{{ route('admin.login.submit') }}"
          class="space-y-5">

        @csrf

        <div>
            <label for="email"
                   class="block text-sm font-semibold text-gray-700 mb-2">
                ایمیل مدیر
            </label>

            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   dir="ltr"
                   required
                   autofocus
                   placeholder="admin@example.com"
                   class="form-input w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3.5 outline-none text-gray-700 placeholder:text-gray-300">

            @error('email')
            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password"
                   class="block text-sm font-semibold text-gray-700 mb-2">
                رمز عبور
            </label>

            <input type="password"
                   id="password"
                   name="password"
                   dir="ltr"
                   required
                   placeholder="رمز عبور خود را وارد کنید"
                   class="form-input w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3.5 outline-none text-gray-700 placeholder:text-gray-300">

            @error('password')
            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                class="login-button w-full py-3.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold shadow-lg shadow-indigo-200">
            ورود به پنل مدیریت
        </button>

    </form>

    <div class="mt-7 pt-5 border-t border-gray-100 text-center">

        <a href="{{ route('home') }}"
           class="text-sm text-gray-400 hover:text-indigo-600 transition-colors">
            ← بازگشت به سایت درنیکا
        </a>

        <p class="text-xs text-gray-300 mt-5">
            © آکادمی درنیکا
        </p>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Login card entrance animation
        const card = document.querySelector('.login-card');

        requestAnimationFrame(() => {
            card.classList.add('loaded');
        });

        // Background movement with mouse
        const orbs = document.querySelectorAll('.orb');

        document.addEventListener('mousemove', function (event) {

            const x = (event.clientX / window.innerWidth - 0.5) * 20;
            const y = (event.clientY / window.innerHeight - 0.5) * 20;

            orbs.forEach((orb, index) => {
                const factor = (index + 1) * 0.5;

                orb.style.marginLeft = `${x * factor}px`;
                orb.style.marginTop = `${y * factor}px`;
            });

        });

    });
</script>

</body>
</html>
