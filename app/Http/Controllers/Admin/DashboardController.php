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
        if (! auth('admin')->user()->isSuperAdmin()) {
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
            'enrollmentChart' => $this->enrollmentChart(),
        ]);
    }
    /**
     * تعداد ثبت‌نام‌های ۱۰ روز اخیر (امروز و ۹ روز قبل)،
     * شامل روزهایی که ثبت‌نامی نداشته‌اند.
     */
    private function enrollmentChart(): array
    {
        $days = 10;
        $start = now()->subDays($days - 1)->startOfDay();

        // تعداد ثبت‌نام در هر روز (فقط روزهایی که ثبت‌نام داشته‌اند)
        $counts = Enrollment::where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        // ساخت هر ۱۰ روز؛ روز بدون ثبت‌نام صفر می‌شود
        $points = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);

            $points[] = [
                'label' => $date->format('m/d'),
                'count' => (int) ($counts[$date->toDateString()] ?? 0),
            ];
        }

        // ارتفاع هر ستون بر اساس بیشترین مقدار (حداکثر ۱۶۰ پیکسل، حداقل ۴)
        $max = max(1, max(array_column($points, 'count')));

        foreach ($points as &$point) {
            $point['bar'] = max(4, (int) round($point['count'] / $max * 160));
        }
        unset($point);

        return [
            'points' => $points,
            'total' => array_sum(array_column($points, 'count')),
        ];
    }
}
