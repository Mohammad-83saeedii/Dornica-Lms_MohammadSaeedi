<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;

// ---------- عمومی ----------
Route::get('/', [HomeController::class, 'index'])->name('home');

// ---------- دوره‌ها ----------
Route::prefix('courses')->name('courses.')->group(function () {

    // لیست دوره‌ها
    Route::get('/', [CourseController::class, 'index'])->name('index');

    // جزئیات دوره
    Route::get('/{course:slug}', [CourseController::class, 'show'])->name('show');

    // مشاهده جلسه دوره (کنترل دسترسی داخل کنترلر انجام می‌شود)..
    Route::get('/{course:slug}/sessions/{session}',
        [EnrollmentController::class, 'showSession']
    )->name('session');
});

// ---------- مهمان ----------
Route::middleware('guest')->group(function () {

    Route::get('register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('register', [AuthController::class, 'register']);

    Route::get('login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('login', [AuthController::class, 'login']);
});

// ---------- احراز هویت‌شده ----------
Route::middleware('auth')->group(function () {

    // خروج از حساب
    Route::post('logout', [AuthController::class, 'logout'])
        ->name('logout');

    // پروفایل
    Route::prefix('profile')->name('profile.')->group(function () {

        Route::get('/', [ProfileController::class, 'edit'])
            ->name('edit');

        Route::put('/', [ProfileController::class, 'update'])
            ->name('update');
    });

    // دوره‌های من
    Route::prefix('my-courses')->name('my-courses.')->group(function () {

        Route::get('/', [EnrollmentController::class, 'myCourses'])
            ->name('index');
    });

    // ثبت‌نام در دوره
    Route::post('courses/{course:slug}/enroll',
        [EnrollmentController::class, 'store']
    )->name('courses.enroll');

    // سفارش‌ها
    Route::prefix('orders')->name('orders.')->group(function () {

        Route::get('/', [OrderController::class, 'index'])
            ->name('index');
    });
// داشبورد مدیر کل؛ فقط مخصوص super_admin
    Route::middleware('role:super_admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/', fn () => view('admin.dashboard'))
                ->name('dashboard');
        });
    // ---------- پنل مدیریت ----------
    Route::middleware('role:super_admin,admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {



            // ---------- مدیریت دوره‌ها ----------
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
            // به‌زودی: CRUD دسته‌بندی‌ها، دوره‌ها، جلسات، کاربران و سفارش‌ها
        });


});
