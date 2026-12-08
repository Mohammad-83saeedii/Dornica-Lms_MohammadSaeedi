<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        try {
            // فقط حساب‌هایی که نقش مدیر کل یا مدیر محتوا دارند پذیرفته می‌شوند
            $credentials = $request->only('email', 'password') + [
                fn ($query) => $query->whereHas(
                    'role',
                    fn ($role) => $role->whereIn('name', [
                        RoleName::SUPER_ADMIN->value,
                        RoleName::ADMIN->value,
                    ])
                ),
            ];

            if (! Auth::attempt($credentials)) {
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'ایمیل یا رمز عبور اشتباه است.']);
            }

            $request->session()->regenerate();

            return redirect()
                ->intended(route('admin.dashboard'))
                ->with('success', 'خوش آمدید مدیر گرامی!');

        } catch (Exception $exception) {
            Log::error('Admin login error: ' . $exception->getMessage(), [
                'email' => $request->email,
            ]);

            return back()
                ->withErrors(['email' => 'خطایی هنگام ورود رخ داد.'])
                ->withInput($request->only('email'));
        }
    }
}
