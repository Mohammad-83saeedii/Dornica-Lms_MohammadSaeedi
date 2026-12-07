<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseSession;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // مدیر محتوا داشبورد آماری ندارد؛ به مدیریت دوره‌ها هدایت می‌شود
        if (! auth()->user()->isSuperAdmin()) {
            return redirect()->route('admin.courses.index');
        }

        return view('admin.dashboard', [
            'usersCount' => User::count(),
            'coursesCount' => Course::published()->count(),
            'categoriesCount' => Category::count(),
            'ordersCount' => Order::count(),
            'sessionsCount' => CourseSession::count(),
            'enrollmentsCount' => Enrollment::count(),
            'mentorsCount' => User::where('is_teacher', true)->count(),
            'studentsCount' => User::whereHas(
                'role',
                fn ($q) => $q->where('name', RoleName::USER->value)
            )->where('is_teacher', false)->count(),
            'totalRevenue' => Order::sum('amount'),
            'latestOrders' => Order::with(['user', 'course'])->latest()->take(6)->get(),
            'latestCourses' => Course::with(['category', 'teacher'])
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
