<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->user()->id;

        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name'  => ['required', 'string', 'max:100'],
            'mobile'     => [
                'required',
                'string',
                'size:11',
                'regex:/^09[0-9]{9}$/',
                Rule::unique('users', 'mobile')->ignore($userId),
            ],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'نام را وارد کنید.',
            'last_name.required'  => 'نام خانوادگی را وارد کنید.',
            'mobile.required'     => 'شماره موبایل را وارد کنید.',
            'mobile.size'         => 'شماره موبایل باید ۱۱ رقم باشد.',
            'mobile.regex'        => 'شماره موبایل باید با ۰۹ شروع شود.',
            'mobile.unique'       => 'این شماره موبایل قبلاً ثبت شده است.',
            'current_password.required_with' => 'برای تغییر رمز، رمز فعلی را وارد کنید.',
            'current_password.current_password' => 'رمز فعلی نادرست است.',
            'password.min' => 'رمز عبور باید حداقل ۸ کاراکتر باشد.',
            'password.confirmed' => 'تکرار رمز عبور مطابقت ندارد.',
            'profile_photo.image' => 'فایل انتخاب‌شده باید تصویر باشد.',
            'profile_photo.mimes' => 'فرمت عکس باید JPG، JPEG، PNG یا WEBP باشد.',
            'profile_photo.max' => 'حجم عکس نباید بیشتر از ۲ مگابایت باشد.',

        ];
    }

    public function attributes(): array
    {
        return [
            'first_name' => 'نام',
            'last_name'  => 'نام خانوادگی',
            'mobile'     => 'شماره موبایل',
            'password'   => 'رمز عبور',
            'current_password' => 'رمز فعلی',
            'profile_photo' => 'عکس پروفایل',
        ];
    }
}
