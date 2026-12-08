<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\User\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CourseSessionController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\AdminAuthController;
// ---------- عمومی ----------
Route::get('/', [HomeController::class, 'index'])->name('home');


// ---------- دوره‌ها ----------
Route::prefix('courses')->name('courses.')->group(function () {

    Route::get('/', [CourseController::class, 'index'])->name('index');

    Route::get('/{course:slug}', [CourseController::class, 'show'])->name('show');

    Route::get('/{course:slug}/sessions/{session}',
        [EnrollmentController::class, 'showSession']
    )->name('session');
});


// ---------- مهمان ----------

// ---------- مهمان ----------
Route::middleware('guest')->group(function () {

    // نمایش فرم ثبت‌نام
    Route::get('register', [AuthController::class, 'showRegister'])
        ->name('register');

    // پردازش ثبت‌نام با محدودیت درخواست
    Route::post('register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1');

    // نمایش فرم ورود
    Route::get('login', [AuthController::class, 'showLogin'])
        ->name('login');

    // پردازش ورود با محدودیت درخواست
    Route::post('login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');
});

// ---------- ورود مدیران (جدا از ورود کاربران) ----------
Route::prefix('admin')->name('admin.')->middleware('guest')->group(function () {

    Route::get('login', [AdminAuthController::class, 'showLogin'])
        ->name('login');

    Route::post('login', [AdminAuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');
});

// ---------- کاربران واردشده ----------
Route::middleware('auth')->group(function () {

    // خروج
    Route::post('logout', [AuthController::class, 'logout'])
        ->name('logout');

    // پروفایل همه کاربران واردشده
    Route::prefix('profile')->name('profile.')->group(function () {

        Route::get('/', [ProfileController::class, 'edit'])
            ->name('edit');

        Route::put('/', [ProfileController::class, 'update'])
            ->name('update');
    });


    // ---------- بخش شخصی کاربر و مدیرکل ----------
    Route::middleware('role:user,super_admin')->group(function () {

        // داشبورد شخصی
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // دوره‌های من
        Route::prefix('my-courses')->name('my-courses.')->group(function () {

            Route::get('/', [EnrollmentController::class, 'myCourses'])
                ->name('index');
        });

        // ثبت‌نام در دوره
        Route::post('courses/{course:slug}/enroll',
            [EnrollmentController::class, 'store']
        )->name('courses.enroll');

        // سفارش‌های شخصی
        Route::prefix('orders')->name('orders.')->group(function () {

            Route::get('/', [OrderController::class, 'index'])
                ->name('index');
        });
    });


    // ---------- پنل مدیریت مدیرکل و مدیر محتوا ----------
    Route::middleware('role:super_admin,admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // مدیریت جلسات هر دوره
            Route::resource('courses.sessions', CourseSessionController::class)
                ->except('show')
                ->scoped();

            // داشبورد مدیریت
            Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])
                ->name('dashboard');

            // مدیریت دوره‌ها
            Route::prefix('courses')->name('courses.')->group(function () {

                Route::get('/', [AdminCourseController::class, 'index'])
                    ->name('index');

                Route::get('/create', [AdminCourseController::class, 'create'])
                    ->name('create');

                Route::post('/', [AdminCourseController::class, 'store'])
                    ->name('store');

                Route::get('/{course}/edit', [AdminCourseController::class, 'edit'])
                    ->name('edit');

                Route::put('/{course}', [AdminCourseController::class, 'update'])
                    ->name('update');

                Route::delete('/{course}', [AdminCourseController::class, 'destroy'])
                    ->name('destroy');
            });

            // مسیرهای مدیریت دسته‌بندی‌ها و جلسات را بعداً اضافه می‌کنیم.
            // مدیریت دسته‌بندی‌ها
            Route::resource('categories', CategoryController::class)
                ->except('show');
        });


    // ---------- بخش اختصاصی مدیرکل ----------
    Route::middleware('role:super_admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
            Route::get('users/{user}', [AdminUserController::class, 'show'])->name('users.show');
            Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
            Route::get('orders/export', [AdminOrderController::class, 'export'])->name('orders.export');
            // مدیریت کاربران
            // مدیریت سفارش‌های همه کاربران
            // تنظیمات مدیریتی
        });

});
