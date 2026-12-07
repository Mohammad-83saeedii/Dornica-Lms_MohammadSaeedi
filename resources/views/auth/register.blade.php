
@extends('layouts.app')

@section('title', 'ثبت‌نام')

@section('content')

    <style>
        .dornica-register {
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

        .register-container {
            width: 100%;
            max-width: 1150px;
            min-height: 680px;
            display: grid;
            grid-template-columns: 1fr 1.1fr;
            background: #fff;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 30px 100px rgba(0,0,0,.4);
            animation: registerAppear .7s ease;
        }

        @keyframes registerAppear {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Brand section */

        .register-brand {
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

        .brand-content {
            position: relative;
            z-index: 2;
        }

        .brand-logo {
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

        .brand-name {
            font-size: 25px;
            font-weight: 900;
            letter-spacing: 1px;
            margin-bottom: 15px;
            direction: ltr;
            text-align: right;
        }

        .brand-heading {
            font-size: 34px;
            line-height: 1.9;
            font-weight: 900;
            margin-bottom: 18px;
        }

        .brand-description {
            color: #b7c8f7;
            font-size: 14px;
            line-height: 2.2;
            max-width: 360px;
        }

        .brand-features {
            margin-top: 40px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .brand-feature {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #e2eaff;
            font-size: 13px;
        }

        .feature-icon {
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

        .brand-decoration {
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

        .brand-bottom {
            position: relative;
            z-index: 2;
            color: #8299d4;
            font-size: 11px;
            margin-top: 45px;
        }

        /* Form section */

        .register-form-section {
            padding: 55px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #fff;
        }

        .form-top {
            margin-bottom: 30px;
        }

        .form-tag {
            display: inline-block;
            padding: 7px 13px;
            background: #eef3ff;
            color: #1645d9;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .form-title {
            font-size: 29px;
            font-weight: 900;
            color: #101a35;
            margin-bottom: 9px;
        }

        .form-subtitle {
            color: #7b8498;
            font-size: 13px;
            line-height: 2;
        }

        .register-fields {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 17px 14px;
        }

        .register-field {
            min-width: 0;
        }

        .register-field.full {
            grid-column: 1 / -1;
        }

        .register-field label {
            display: block;
            color: #293650;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .register-input {
            width: 100%;
            height: 48px;
            box-sizing: border-box;
            border: 1px solid #e1e7f2;
            border-radius: 10px;
            background: #f7f9fd;
            padding: 0 13px;
            outline: none;
            color: #17213a;
            font-size: 13px;
            transition: .25s ease;
        }

        .register-input::placeholder {
            color: #a4adbd;
        }

        .register-input:focus {
            background: #fff;
            border-color: #2860f5;
            box-shadow: 0 0 0 4px rgba(40,96,245,.09);
        }

        .register-error {
            color: #e5484d;
            font-size: 11px;
            margin-top: 6px;
        }

        .register-button {
            width: 100%;
            height: 51px;
            border: none;
            border-radius: 11px;
            margin-top: 25px;
            background: linear-gradient(120deg, #1552f5, #0e35c8);
            color: white;
            font-size: 14px;
            font-weight: 900;
            cursor: pointer;
            transition: .3s ease;
            box-shadow: 0 8px 20px rgba(21,82,245,.2);
        }

        .register-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(21,82,245,.32);
        }

        .register-button:active {
            transform: scale(.98);
        }

        .register-footer {
            text-align: center;
            color: #8992a4;
            font-size: 12px;
            margin-top: 25px;
        }

        .register-footer a {
            color: #1750e9;
            font-weight: 900;
            text-decoration: none;
            margin-right: 5px;
        }

        .register-footer a:hover {
            color: #082da5;
        }

        .register-security {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 25px;
            color: #a0a9b9;
            font-size: 10px;
        }

        @media(max-width: 850px) {
            .register-container {
                grid-template-columns: 1fr;
                max-width: 560px;
            }

            .register-brand {
                padding: 35px;
            }

            .brand-logo {
                margin-bottom: 20px;
            }

            .brand-heading {
                font-size: 25px;
            }

            .brand-features {
                display: grid;
                grid-template-columns: 1fr 1fr;
                margin-top: 25px;
            }

            .brand-bottom {
                margin-top: 25px;
            }

            .register-form-section {
                padding: 40px 35px;
            }
        }

        @media(max-width: 480px) {
            .dornica-register {
                padding: 20px 12px;
            }

            .register-container {
                border-radius: 17px;
            }

            .register-brand {
                padding: 28px 23px;
            }

            .register-form-section {
                padding: 32px 22px;
            }

            .register-fields {
                grid-template-columns: 1fr;
            }

            .register-field.full {
                grid-column: auto;
            }

            .brand-heading {
                font-size: 22px;
            }

            .form-title {
                font-size: 25px;
            }
        }
    </style>

    <div class="dornica-register">

        <div class="register-container">

            <!-- Brand Panel -->

            <div class="register-brand">

                <div class="brand-decoration"></div>

                <div class="brand-content">

                    <div class="brand-logo">D</div>

                    <div class="brand-name">DORNICA LMS</div>

                    <h2 class="brand-heading">
                        مسیر یادگیری تو
                        <br>
                        از اینجا آغاز می‌شود.
                    </h2>

                    <p class="brand-description">
                        به دورنیکا بپیوندید و وارد دنیایی از آموزش،
                        یادگیری مهارت‌های جدید و پیشرفت حرفه‌ای شوید.
                    </p>

                    <div class="brand-features">

                        <div class="brand-feature">
                            <span class="feature-icon">✦</span>
                            آموزش آنلاین و ساختارمند
                        </div>

                        <div class="brand-feature">
                            <span class="feature-icon">✓</span>
                            دسترسی به دوره‌های آموزشی
                        </div>

                        <div class="brand-feature">
                            <span class="feature-icon">↗</span>
                            همراهی در مسیر پیشرفت
                        </div>

                    </div>

                </div>

                <div class="brand-bottom">
                    © {{ date('Y') }} Dornica LMS. All rights reserved.
                </div>

            </div>


            <!-- Registration Form -->

            <div class="register-form-section">

                <div class="form-top">

                <span class="form-tag">
                    CREATE YOUR ACCOUNT
                </span>

                    <h1 class="form-title">
                        ایجاد حساب کاربری
                    </h1>

                    <p class="form-subtitle">
                        اطلاعات خود را وارد کنید تا عضویت شما در دورنیکا آغاز شود.
                    </p>

                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="register-fields">

                        <div class="register-field">

                            <label for="first_name">نام</label>

                            <input
                                id="first_name"
                                type="text"
                                name="first_name"
                                value="{{ old('first_name') }}"
                                placeholder="نام خود را وارد کنید"
                                autocomplete="given-name"
                                class="register-input"
                                required
                            >

                            @error('first_name')
                            <p class="register-error">{{ $message }}</p>
                            @enderror

                        </div>


                        <div class="register-field">

                            <label for="last_name">نام خانوادگی</label>

                            <input
                                id="last_name"
                                type="text"
                                name="last_name"
                                value="{{ old('last_name') }}"
                                placeholder="نام خانوادگی"
                                autocomplete="family-name"
                                class="register-input"
                                required
                            >

                            @error('last_name')
                            <p class="register-error">{{ $message }}</p>
                            @enderror

                        </div>


                        <div class="register-field full">

                            <label for="email">آدرس ایمیل</label>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="example@email.com"
                                autocomplete="email"
                                class="register-input"
                                required
                            >

                            @error('email')
                            <p class="register-error">{{ $message }}</p>
                            @enderror

                        </div>


                        <div class="register-field full">

                            <label for="mobile">شماره موبایل</label>

                            <input
                                id="mobile"
                                type="text"
                                name="mobile"
                                value="{{ old('mobile') }}"
                                placeholder="09xxxxxxxxx"
                                autocomplete="tel"
                                class="register-input"
                                required
                            >

                            @error('mobile')
                            <p class="register-error">{{ $message }}</p>
                            @enderror

                        </div>


                        <div class="register-field">

                            <label for="password">رمز عبور</label>

                            <input
                                id="password"
                                type="password"
                                name="password"
                                placeholder="رمز عبور"
                                autocomplete="new-password"
                                class="register-input"
                                required
                            >

                            @error('password')
                            <p class="register-error">{{ $message }}</p>
                            @enderror

                        </div>


                        <div class="register-field">

                            <label for="password_confirmation">تکرار رمز عبور</label>

                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                placeholder="تکرار رمز عبور"
                                autocomplete="new-password"
                                class="register-input"
                                required
                            >

                        </div>

                    </div>


                    <button type="submit" class="register-button">
                        ایجاد حساب کاربری
                        ←
                    </button>

                </form>


                <div class="register-footer">
                    قبلاً حساب کاربری ساخته‌اید؟
                    <a href="{{ route('login') }}">وارد شوید</a>
                </div>

                <div class="register-security">
                    <span>🔒</span>
                    اطلاعات شما با امنیت در سامانه نگهداری می‌شود.
                </div>

            </div>

        </div>

    </div>

@endsection
