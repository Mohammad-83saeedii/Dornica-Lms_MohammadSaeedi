
@extends('layouts.app')

@section('title', 'داشبورد کاربری')

@section('content')

    <div class="user-dashboard">

        {{-- Header --}}
        <div class="dashboard-header">
            <div>
                <h1>داشبورد کاربری</h1>
                <p>
                    خوش آمدی،
                    {{ $user->first_name ?? $user->name ?? 'کاربر عزیز' }}
                </p>
            </div>

            <a href="{{ route('profile.edit') }}" class="profile-button">
                ویرایش پروفایل
            </a>
        </div>

        {{-- Statistics --}}
        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-icon blue">📚</div>
                <div>
                    <span>دوره‌های من</span>
                    <h2 class="counter">{{ $enrollments->count() }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">🛒</div>
                <div>
                    <span>تعداد سفارش‌ها</span>
                    <h2 class="counter">{{ $orders->count() }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">⏳</div>
                <div>
                    <span>سفارش‌های در انتظار</span>
                    <h2 class="counter">
                        {{ $orders->where('status', 'pending')->count() }}
                    </h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple">✓</div>
                <div>
                    <span>سفارش‌های پرداخت‌شده</span>
                    <h2 class="counter">
                        {{ $orders->whereIn('status', ['paid', 'completed'])->count() }}
                    </h2>
                </div>
            </div>

        </div>

        {{-- Quick Access --}}
        <div class="dashboard-section">
            <div class="section-header">
                <h3>دسترسی سریع</h3>
            </div>

            <div class="quick-grid">

                <a href="{{ route('my-courses.index') }}" class="quick-card">
                    <span>📚</span>
                    <div>
                        <strong>دوره‌های من</strong>
                        <small>مشاهده دوره‌های ثبت‌نام‌شده</small>
                    </div>
                </a>

                <a href="{{ route('orders.index') }}" class="quick-card">
                    <span>🛍️</span>
                    <div>
                        <strong>سفارش‌های من</strong>
                        <small>پیگیری سفارش‌ها و پرداخت‌ها</small>
                    </div>
                </a>

                <a href="{{ route('profile.edit') }}" class="quick-card">
                    <span>👤</span>
                    <div>
                        <strong>پروفایل من</strong>
                        <small>مشاهده و ویرایش اطلاعات</small>
                    </div>
                </a>

                <a href="{{ route('courses.index') }}" class="quick-card">
                    <span>🎓</span>
                    <div>
                        <strong>مشاهده دوره‌ها</strong>
                        <small>انتخاب و خرید دوره جدید</small>
                    </div>
                </a>

            </div>
        </div>

        {{-- My Courses --}}
        <div class="dashboard-section">

            <div class="section-header">
                <h3>آخرین دوره‌های من</h3>
                <a href="{{ route('my-courses.index') }}">مشاهده همه</a>
            </div>

            @forelse($enrollments->take(5) as $enrollment)

                <div class="list-item">
                    <div class="item-info">
                        <div class="item-icon">📘</div>
                        <div>
                            <strong>
                                {{ $enrollment->course->title ?? 'دوره آموزشی' }}
                            </strong>
                            <small>
                                تاریخ ثبت‌نام:
                                {{ $enrollment->created_at?->format('Y/m/d') ?? '—' }}
                            </small>
                        </div>
                    </div>

                    <span class="item-status success">ثبت‌نام‌شده</span>
                </div>

            @empty

                <div class="empty-state">
                    <span>📚</span>
                    <p>هنوز در هیچ دوره‌ای ثبت‌نام نکرده‌اید.</p>
                    <a href="{{ route('courses.index') }}">مشاهده دوره‌ها</a>
                </div>

            @endforelse

        </div>

        {{-- Recent Orders --}}
        <div class="dashboard-section">

            <div class="section-header">
                <h3>آخرین سفارش‌ها</h3>
                <a href="{{ route('orders.index') }}">مشاهده همه</a>
            </div>

            @forelse($orders->take(5) as $order)

                @php
                    $statusLabels = [
                        'paid' => 'پرداخت‌شده',
                        'pending' => 'در انتظار پرداخت',
                        'failed' => 'ناموفق',
                        'cancelled' => 'لغوشده',
                        'completed' => 'تکمیل‌شده',
                    ];

                    $statusClasses = [
                        'paid' => 'success',
                        'pending' => 'warning',
                        'failed' => 'danger',
                        'cancelled' => 'muted',
                        'completed' => 'success',
                    ];

                    $status = $order->status ?? 'pending';
                @endphp

                <div class="list-item">
                    <div class="item-info">
                        <div class="item-icon">🧾</div>
                        <div>
                            <strong>
                                سفارش شماره {{ $order->id }}
                            </strong>
                            <small>
                                {{ $order->created_at?->format('Y/m/d') ?? '—' }}
                                <span class="order-price">
                                {{ number_format($order->total_amount ?? $order->amount ?? 0) }}
                                تومان
                            </span>
                            </small>
                        </div>
                    </div>

                    <span class="item-status {{ $statusClasses[$status] ?? 'muted' }}">
                    {{ $statusLabels[$status] ?? $status }}
                </span>
                </div>

            @empty

                <div class="empty-state">
                    <span>🛍️</span>
                    <p>هنوز سفارشی ثبت نکرده‌اید.</p>
                    <a href="{{ route('courses.index') }}">مشاهده دوره‌ها</a>
                </div>

            @endforelse

        </div>

    </div>

@endsection


{{-- CSS --}}
@push('styles')

    <style>
        .user-dashboard {
            direction: rtl;
            padding: 25px 0;
            color: #263248;
        }

        .user-dashboard * {
            box-sizing: border-box;
        }

        .dashboard-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 30px;
        }

        .dashboard-header h1 {
            font-size: 25px;
            font-weight: 800;
            margin: 0 0 8px;
        }

        .dashboard-header p {
            color: #8792a5;
            margin: 0;
            font-size: 14px;
        }

        .profile-button {
            background: #2563eb;
            color: white;
            padding: 11px 20px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            transition: .2s;
        }

        .profile-button:hover {
            background: #1d4ed8;
            color: white;
            transform: translateY(-2px);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 22px;
            background: white;
            border: 1px solid #edf0f5;
            border-radius: 13px;
            transition: .2s;
        }

        .stat-card:hover,
        .quick-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 22px rgba(0,0,0,.06);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            font-size: 22px;
        }

        .stat-icon.blue { background: #e8f0ff; }
        .stat-icon.green { background: #e5f8ee; }
        .stat-icon.orange { background: #fff3df; }
        .stat-icon.purple { background: #f1eaff; }

        .stat-card span {
            display: block;
            font-size: 12px;
            color: #8993a5;
        }

        .stat-card h2 {
            margin: 7px 0 0;
            font-size: 25px;
            font-weight: 800;
        }

        .dashboard-section {
            background: white;
            border: 1px solid #edf0f5;
            border-radius: 13px;
            padding: 22px;
            margin-bottom: 25px;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 20px;
        }

        .section-header h3 {
            font-size: 17px;
            font-weight: 800;
            margin: 0;
        }

        .section-header a {
            color: #2563eb;
            font-size: 12px;
            text-decoration: none;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .quick-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            border: 1px solid #edf0f5;
            border-radius: 11px;
            text-decoration: none;
            color: #263248;
            transition: .2s;
        }

        .quick-card > span {
            font-size: 25px;
        }

        .quick-card strong,
        .quick-card small {
            display: block;
        }

        .quick-card strong {
            font-size: 13px;
            margin-bottom: 6px;
        }

        .quick-card small {
            color: #8993a5;
            font-size: 11px;
        }

        .list-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 15px 0;
            border-bottom: 1px solid #f0f2f6;
        }

        .list-item:last-child {
            border-bottom: 0;
        }

        .item-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .item-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            background: #f2f5fa;
            border-radius: 10px;
            font-size: 19px;
        }

        .item-info strong,
        .item-info small {
            display: block;
        }

        .item-info strong {
            font-size: 13px;
            margin-bottom: 7px;
        }

        .item-info small {
            color: #929bad;
            font-size: 11px;
        }

        .order-price {
            margin-right: 10px;
        }

        .item-status {
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            white-space: nowrap;
        }

        .item-status.success {
            background: #e6f8ed;
            color: #159447;
        }

        .item-status.warning {
            background: #fff4dc;
            color: #b77908;
        }

        .item-status.danger {
            background: #ffe8e8;
            color: #dc3636;
        }

        .item-status.muted {
            background: #f0f1f3;
            color: #737b88;
        }

        .empty-state {
            text-align: center;
            padding: 30px 15px;
            color: #8993a5;
        }

        .empty-state span {
            font-size: 35px;
        }

        .empty-state p {
            font-size: 13px;
        }

        .empty-state a {
            display: inline-block;
            margin-top: 5px;
            color: #2563eb;
            font-size: 13px;
            text-decoration: none;
        }

        @media (max-width: 992px) {
            .stats-grid,
            .quick-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 576px) {
            .user-dashboard {
                padding: 15px 0;
            }

            .dashboard-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .dashboard-header h1 {
                font-size: 21px;
            }

            .stats-grid,
            .quick-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .dashboard-section {
                padding: 15px;
            }

            .list-item {
                align-items: flex-start;
            }

            .item-status {
                font-size: 10px;
            }
        }
    </style>

@endpush
