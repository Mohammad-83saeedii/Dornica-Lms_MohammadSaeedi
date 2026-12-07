<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CourseSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $course = $this->route('course');
        $session = $this->route('session');

        return [
            'title' => ['required', 'string', 'max:200'],
            'short_description' => ['required', 'string', 'max:500'],
            'session_order' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('course_sessions', 'session_order')
                    ->where('course_id', $course->id)
                    ->ignore($session?->id),
            ],
            'video_url' => ['required', 'url', 'max:255'],
            'is_free_preview' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'عنوان جلسه',
            'short_description' => 'توضیح کوتاه',
            'session_order' => 'ترتیب',
            'video_url' => 'لینک ویدیو',
            'is_free_preview' => 'پیش‌نمایش رایگان',
        ];
    }

    public function messages(): array
    {
        return [
            'session_order.unique' => 'این ترتیب قبلاً برای جلسه‌ی دیگری در این دوره استفاده شده است.',
        ];
    }
}
