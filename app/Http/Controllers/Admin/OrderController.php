<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Writer\XLSX\Writer;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $query = $this->filteredQuery($search);

        //بر اساس جستجوی فعلی (بدون صفحه‌بندی)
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
     * خروجی اکسل: همه‌ی سفارش‌هایی که با جستجوی اعمال‌شده می‌خوانند
     * (نه فقط صفحه‌ی فعلی).
     */
    public function export(Request $request)
    {
        $search = trim((string) $request->input('q'));

        $orders = $this->filteredQuery($search)
            ->latest()
            ->get();

        $path = sys_get_temp_dir() . '/orders_' . uniqid() . '.xlsx';

        $writer = new Writer(new Options());
        $writer->openToFile($path);

        $writer->addRow(Row::fromValues([
            'شناسه',
            'کاربر',
            'ایمیل',
            'دوره',
            'مبلغ (تومان)',
            'وضعیت',
            'تاریخ',
        ]));

        foreach ($orders as $order) {
            $writer->addRow(Row::fromValues([
                $order->id,
                trim(($order->user?->first_name ?? '') . ' ' . ($order->user?->last_name ?? '')),
                $order->user?->email ?? '',
                $order->course?->title ?? '',
                $order->amount,
                $order->status === 'completed' ? 'تکمیل‌شده' : $order->status,
                $order->created_at?->format('Y-m-d H:i') ?? '',
            ]));
        }

        $writer->close();

        return response()
            ->download($path, 'orders-' . now()->format('Ymd-His') . '.xlsx')
            ->deleteFileAfterSend(true);
    }

    /**
     * کوئری سفارش‌ها با رعایت جستجو (نام کاربر یا عنوان دوره).
     * هم فهرست صفحه و هم خروجی اکسل از همین استفاده می‌کنند.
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
