<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $query = $this->filteredQuery($search);

        // مجموع‌ها بر اساس همان جستجوی فعلی (بدون صفحه‌بندی)
        $summary = [
            'count' => (clone $query)->count(),
            'total' => (clone $query)->sum('amount'),
        ];

        $orders = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'search', 'summary'));
    }

    /**
     * کوئری سفارش‌ها با رعایت جستجو (نام کاربر یا عنوان دوره).
     */
    private function filteredQuery(string $search): Builder
    {
        return Order::with(['user', 'course'])
            ->when($search !== '', function ($query) use ($search) {
                $like = "%{$search}%";

                $query->where(function ($q) use ($like) {
                    $q->whereHas('user', function ($u) use ($like) {
                        $u->where('first_name', 'like', $like)
                            ->orWhere('last_name', 'like', $like)
                            ->orWhereRaw("CONCAT(first_name, ' ', last_name) like ?", [$like]);
                    })->orWhereHas('course', function ($c) use ($like) {
                        $c->where('title', 'like', $like);
                    });
                });
            });
    }
}
