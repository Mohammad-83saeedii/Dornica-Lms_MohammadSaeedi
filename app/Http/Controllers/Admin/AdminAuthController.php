<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
            // فقط مدیر فعال؛ ورود روی guard مستقل admin
            $credentials = $request->only('email', 'password') + ['is_active' => true];

            if (! Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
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

    public function logout(Request $request): RedirectResponse
    {
        Log::info('Admin logged out', [
            'admin_id' => Auth::guard('admin')->id(),
        ]);

        Auth::guard('admin')->logout();



        return redirect()->route('admin.login')
            ->with('success', 'با موفقیت از پنل مدیریت خارج شدید.');
    }
}
