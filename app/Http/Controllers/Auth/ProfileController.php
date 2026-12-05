<?php
// app/Http/Controllers/Auth/ProfileController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\UpdateProfileRequest;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('auth.profile', [
            'user' => auth()->user(),
        ]);
    }

    public function update(UpdateProfileRequest $request)
    {
        try {
            $user = $request->user();

            $validated = $request->validated();

            $data = [
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'mobile' => $validated['mobile'],
            ];

            if (!empty($validated['password'])) {
                $data['password'] = Hash::make($validated['password']);
            }

            $user->update($data);

            return redirect()
                ->route('profile.edit')
                ->with('success', 'پروفایل با موفقیت به‌روزرسانی شد.');

        } catch (Exception $exception) {
            Log::error('Profile update error: ' . $exception->getMessage(), [
                'user_id' => auth()->id(),
            ]);

            return back()
                ->withErrors('خطایی هنگام به‌روزرسانی پروفایل رخ داد!')
                ->withInput($request->except([
                    'password',
                    'password_confirmation',
                    'current_password',
                ]));
        }
    }
}
