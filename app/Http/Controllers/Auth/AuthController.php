<?php
// app/Http/Controllers/Auth/AuthController.php

namespace App\Http\Controllers\Auth;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Role;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        try {
            $data = $request->validated();

            $userRole = Role::where('name', RoleName::USER->value)->firstOrFail();

            $user = User::create([
                'role_id' => $userRole->id,
                'first_name' => $data['first_name'],
                'last_name'  => $data['last_name'],
                'email'      => $data['email'],
                'mobile'     => $data['mobile'],
                'password'   => Hash::make($data['password']),
                'is_teacher' => false,
            ]);

            Auth::login($user);

            return redirect()
                ->route('home')
                ->with('success', 'ثبت‌نام با موفقیت انجام شد. خوش آمدید!');

        } catch (Exception $exception) {
            Log::error('Register error: ' . $exception->getMessage(), [
                'email' => $request->email,
            ]);

            return back()
                ->withErrors('خطایی هنگام ثبت‌نام رخ داد!')
                ->withInput();
        }
    }

    public function showLogin()
    {
        return view('auth.login');
    }


    public function login(LoginRequest $request)
    {
        try {
            // این صفحه فقط برای کاربران عادی است؛ مدیران از /admin/login وارد می‌شوند
            $credentials = $request->only('email', 'password') + [
                    fn ($query) => $query->whereHas(
                        'role',
                        fn ($role) => $role->where('name', RoleName::USER->value)
                    ),
                ];

            if (!Auth::attempt($credentials, $request->boolean('remember'))) {
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors([
                        'email' => 'ایمیل یا رمز عبور اشتباه است.',
                    ]);
            }

            $request->session()->regenerate();

            $user = Auth::user();



            if ($user->isTeacher()) {
                return redirect()
                    ->route('home')
                    ->with('success', 'خوش آمدید مدرس گرامی!');
            }

            return redirect()
                ->intended(route('home'))
                ->with('success', 'با موفقیت وارد شدید.');

        } catch (Exception $exception) {
            Log::error('Login error: ' . $exception->getMessage(), [
                'email' => $request->email,
            ]);

            return back()
                ->withErrors('خطایی هنگام ورود رخ داد!')
                ->withInput();
        }
    }


    public function logout(Request $request)
    {
        try {
            $wasAdmin = Auth::user()?->isAdminOrSuperAdmin() ?? false;

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return $wasAdmin
                ? redirect()->route('admin.login')->with('success', 'با موفقیت خارج شدید.')
                : redirect()->route('home')->with('success', 'با موفقیت خارج شدید.');
        } catch (Exception $exception) {
            Log::error('Logout error: ' . $exception->getMessage());

            return redirect()->route('home');
        }
    }
}
