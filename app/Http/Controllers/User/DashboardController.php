<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $enrollments = $user->enrollments()
            ->with('course')
            ->latest()
            ->get();

        $orders = $user->orders()
            ->with('course')
            ->latest()
            ->get();

        return view('user.dashboard', compact(
            'user',
            'enrollments',
            'orders'
        ));
    }
}
