<?php

namespace App\Http\Requests\Admin;

use App\Enums\CourseStatus;
use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:200',
            ],
            'slug' => [
                'required', 'string', 'max:200',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique(Course::class, 'slug')->withoutTrashed(),            ],
            'category_id' => [
                'required',
                Rule::exists(Category::class, 'id')->withoutTrashed(),
            ],
            'teacher_id' => [
                'required',
                Rule::exists(User::class, 'id')
                    ->where('is_teacher', true)
                    ->withoutTrashed(),
            ],
            'short_description' => [
                'required',
                'string',
                'max:500',
            ],
            'description' => [
                'required',
                'string',
                'max:10000',
            ],
            'status' => [
                'required',
                new Enum(CourseStatus::class),
            ],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
    public function messages(): array
    {
        return [
            'slug.regex' => 'آدرس دوره فقط می‌تواند شامل حروف انگلیسی کوچک، عدد و خط تیره باشد (مثلاً javascript-full-course).',
            'slug.unique' => 'این آدرس قبلاً برای دوره‌ی دیگری استفاده شده است.',
            'image.required' => 'تصویر دوره الزامی است.',
            'image.mimes' => 'تصویر دوره فقط می‌تواند JPG، PNG یا WebP باشد.',
            'image.max' => 'حجم تصویر دوره نباید بیشتر از ۲ مگابایت باشد.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'عنوان دوره',
            'slug' => 'آدرس دوره',
            'category_id' => 'دسته‌بندی',
            'teacher_id' => 'مدرس',
            'short_description' => 'توضیح کوتاه',
            'description' => 'توضیحات دوره',
            'status' => 'وضعیت',
            'image' => 'تصویر دوره',
        ];
    }
}
