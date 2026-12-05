<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name'  => ['required', 'string', 'max:100'],
            'email'      => ['required', 'email', 'max:255', 'unique:users,email'],
            'mobile'     => ['required', 'string', 'size:11', 'regex:/^09[0-9]{9}$/', 'unique:users,mobile'],
            'password'   => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'نام را وارد کنید.',
            'last_name.required'  => 'نام خانوادگی را وارد کنید.',
            'email.required'      => 'ایمیل را وارد کنید.',
            'email.email'         => 'ایمیل معتبر نیست.',
            'email.unique'        => 'این ایمیل قبلاً ثبت شده است.',
            'mobile.required'     => 'شماره موبایل را وارد کنید.',
            'mobile.size'         => 'شماره موبایل باید ۱۱ رقم باشد.',
            'mobile.regex'        => 'شماره موبایل باید با ۰۹ شروع شود.',
            'mobile.unique'       => 'این شماره موبایل قبلاً ثبت شده است.',
            'password.required'   => 'رمز عبور را وارد کنید.',
            'password.min'        => 'رمز عبور باید حداقل ۸ کاراکتر باشد.',
            'password.confirmed'  => 'تکرار رمز عبور مطابقت ندارد.',
        ];
    }

    public function attributes(): array
    {
        return [
            'first_name' => 'نام',
            'last_name'  => 'نام خانوادگی',
            'email'      => 'ایمیل',
            'mobile'     => 'شماره موبایل',
            'password'   => 'رمز عبور',
        ];
    }
}
