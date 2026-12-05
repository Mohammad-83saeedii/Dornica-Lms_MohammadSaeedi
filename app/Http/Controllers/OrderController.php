<?php
// app/Http/Controllers/OrderController.php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function index()
    {
        try {
            $orders = Auth::user()
                ->orders()
                ->with('course')
                ->latest()
                ->paginate(10);

            return view('orders.index', compact('orders'));
        } catch (Exception $exception) {
            Log::error('Orders index error: ' . $exception->getMessage(), [
                'user_id' => auth()->id(),
            ]);

            return back()->with('error', 'خطایی در بارگذاری سفارش‌ها رخ داد.');
        }
    }
}
