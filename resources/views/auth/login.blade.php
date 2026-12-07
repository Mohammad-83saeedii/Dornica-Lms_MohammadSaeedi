
@extends('layouts.app')

@section('title', 'ورود')

@section('content')

    <style>
        .dornica-login {
            min-height: 90vh;
            padding: 45px 5%;
            background:
                radial-gradient(circle at 15% 20%, rgba(15,65,254,.22), transparent 35%),
                radial-gradient(circle at 85% 85%, rgba(14,47,152,.3), transparent 35%),
                #050914;
            display: flex;
            align-items: center;
            justify-content: center;
            direction: rtl;
            font-family: inherit;
        }

        .login-container {
            width: 100%;
            max-width: 1150px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1fr 1.1fr;
            background: #fff;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 30px 100px rgba(0,0,0,.4);
            animation: loginAppear .7s ease;
        }

        @keyframes loginAppear {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Brand Panel */

        .login-brand {
            background:
                radial-gradient(circle at 20% 20%, rgba(52,104,255,.4), transparent 40%),
                linear-gradient(145deg, #07133b, #041052 55%, #020827);
            padding: 55px 45px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-brand-content {
            position: relative;
            z-index: 2;
        }

        .login-brand-logo {
            width: 58px;
            height: 58px;
            border-radius: 17px;
            background: linear-gradient(135deg, #3973ff, #0f41fe);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            font-weight: 900;
            box-shadow: 0 10px 35px rgba(15,65,254,.5);
            margin-bottom: 45px;
        }

        .login-brand-name {
            font-size: 25px;
            font-weight: 900;
            letter-spacing: 1px;
            margin-bottom: 15px;
            direction: ltr;
            text-align: right;
        }

        .login-brand-heading {
            font-size: 34px;
            line-height: 1.9;
            font-weight: 900;
            margin-bottom: 18px;
        }

        .login-brand-description {
            color: #b7c8f7;
            font-size: 14px;
            line-height: 2.2;
            max-width: 360px;
        }

        .login-brand-features {
            margin-top: 40px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .login-brand-feature {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #e2eaff;
            font-size: 13px;
        }

        .login-feature-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: rgba(255,255,255,.09);
            border: 1px solid rgba(255,255,255,.12);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #80a5ff;
            font-size: 16px;
        }

        .login-decoration {
            position: absolute;
            width: 330px;
            height: 330px;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 50%;
            left: -150px;
            bottom: -150px;
            box-shadow:
                0 0 0 35px rgba(255,255,255,.025),
                0 0 0 75px rgba(255,255,255,.018);
            pointer-events: none;
        }

        .login-brand-bottom {
            position: relative;
            z-index: 2;
            color: #8299d4;
            font-size: 11px;
            margin-top: 45px;
        }

        /* Login Form */

        .login-form-section {
            padding: 55px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #fff;
        }

        .login-form-top {
            margin-bottom: 35px;
        }

        .login-form-tag {
            display: inline-block;
            padding: 7px 13px;
            background: #eef3ff;
            color: #1645d9;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .login-form-title {
            font-size: 29px;
            font-weight: 900;
            color: #101a35;
            margin-bottom: 9px;
        }

        .login-form-subtitle {
            color: #7b8498;
            font-size: 13px;
            line-height: 2;
        }

        .login-input-group {
            margin-bottom: 23px;
        }

        .login-input-group label {
            display: block;
            color: #293650;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .login-input {
            width: 100%;
            height: 51px;
            box-sizing: border-box;
            border: 1px solid #e1e7f2;
            border-radius: 11px;
            background: #f7f9fd;
            padding: 0 15px;
            outline: none;
            color: #17213a;
            font-size: 13px;
            transition: .25s ease;
        }

        .login-input::placeholder {
            color: #a4adbd;
        }

        .login-input:focus {
            background: #fff;
            border-color: #2860f5;
            box-shadow: 0 0 0 4px rgba(40,96,245,.09);
        }

        .login-error {
            color: #e5484d;
            font-size: 11px;
            margin-top: 7px;
        }

        .login-remember {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #64708a;
            font-size: 12px;
            cursor: pointer;
            margin: 5px 0 25px;
        }

        .login-remember input {
            width: 16px;
            height: 16px;
            accent-color: #1552f5;
            cursor: pointer;
        }

        .login-button {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(120deg, #1552f5, #0e35c8);
            color: white;
            font-size: 14px;
            font-weight: 900;
            cursor: pointer;
            transition: .3s ease;
            box-shadow: 0 8px 20px rgba(21,82,245,.2);
        }

        .login-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(21,82,245,.32);
        }

        .login-button:active {
            transform: scale(.98);
        }

        .login-register {
            text-align: center;
            color: #8992a4;
            font-size: 12px;
            margin-top: 27px;
            padding-top: 23px;
            border-top: 1px solid #edf0f5;
        }

        .login-register a {
            color: #1750e9;
            font-weight: 900;
            text-decoration: none;
            margin-right: 5px;
        }

        .login-register a:hover {
            color: #082da5;
        }

        .login-security {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 25px;
            color: #a0a9b9;
            font-size: 10px;
        }

        @media(max-width: 850px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 560px;
            }

            .login-brand {
                padding: 35px;
            }

            .login-brand-logo {
                margin-bottom: 20px;
            }

            .login-brand-heading {
                font-size: 25px;
            }

            .login-brand-features {
                display: grid;
                grid-template-columns: 1fr 1fr;
                margin-top: 25px;
            }

            .login-brand-bottom {
                margin-top: 25px;
            }

            .login-form-section {
                padding: 40px 35px;
            }
        }

        @media(max-width: 480px) {
            .dornica-login {
                padding: 20px 12px;
            }

            .login-container {
                border-radius: 17px;
            }

            .login-brand {
                padding: 28px 23px;
            }

            .login-form-section {
                padding: 32px 22px;
            }

            .login-brand-heading {
                font-size: 22px;
            }

            .login-form-title {
                font-size: 25px;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            .login-container {
                animation: none;
            }

            .login-input,
            .login-button {
                transition: none;
            }
        }
    </style>

    <div class="dornica-login">

        <div class="login-container">

            <!-- Brand Panel -->

            <div class="login-brand">

                <div class="login-decoration"></div>

                <div class="login-brand-content">

                    <div class="login-brand-logo">D</div>

                    <div class="login-brand-name">DORNICA LMS</div>

                    <h2 class="login-brand-heading">
                        دوباره به دنیای
                        <br>
                        یادگیری برگردید.
                    </h2>

                    <p class="login-brand-description">
                        یادگیری متوقف نمی‌شود.
                        وارد حساب خود شوید و مسیر آموزش،
                        توسعه مهارت‌ها و پیشرفت حرفه‌ای را ادامه دهید.
                    </p>

                    <div class="login-brand-features">

                        <div class="login-brand-feature">
                            <span class="login-feature-icon">✦</span>
                            دسترسی به دوره‌های آموزشی
                        </div>

                        <div class="login-brand-feature">
                            <span class="login-feature-icon">✓</span>
                            ادامه یادگیری از آخرین مرحله
                        </div>

                        <div class="login-brand-feature">
                            <span class="login-feature-icon">↗</span>
                            مدیریت مسیر پیشرفت شما
                        </div>

                    </div>

                </div>

                <div class="login-brand-bottom">
                    © {{ date('Y') }} Dornica LMS. All rights reserved.
                </div>

            </div>


            <!-- Login Form -->

            <div class="login-form-section">

                <div class="login-form-top">

                <span class="login-form-tag">
                    SECURE ACCESS
                </span>

                    <h1 class="login-form-title">
                        خوش آمدید!
                    </h1>

                    <p class="login-form-subtitle">
                        برای ورود به حساب کاربری خود اطلاعات زیر را وارد کنید.
                    </p>

                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="login-input-group">

                        <label for="email">آدرس ایمیل</label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="example@email.com"
                            autocomplete="email"
                            class="login-input"
                            required
                        >

                        @error('email')
                        <p class="login-error">{{ $message }}</p>
                        @enderror

                    </div>


                    <div class="login-input-group">

                        <label for="password">رمز عبور</label>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="رمز عبور خود را وارد کنید"
                            autocomplete="current-password"
                            class="login-input"
                            required
                        >

                        @error('password')
                        <p class="login-error">{{ $message }}</p>
                        @enderror

                    </div>


                    <label class="login-remember">
                        <input type="checkbox" name="remember" value="1">
                        مرا به خاطر بسپار
                    </label>


                    <button type="submit" class="login-button">
                        ورود به حساب کاربری
                        ←
                    </button>

                </form>


                <div class="login-register">
                    هنوز حساب کاربری ندارید؟
                    <a href="{{ route('register') }}">ثبت‌نام کنید</a>
                </div>

                <div class="login-security">
                    <span>🔒</span>
                    ورود امن به سامانه Dornica LMS
                </div>

            </div>

        </div>

    </div>

@endsection
