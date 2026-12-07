<?php

namespace App\Http\Requests\Admin;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $category = $this->route('category');

        return [
            'title' => ['required', 'string', 'max:150'],
            // ستون slug در دیتابیس یکتاست و ردیف‌های Soft Delete هم حساب می‌شوند
            'slug' => [
                'required',
                'string',
                'max:150',
                Rule::unique(Category::class, 'slug')->ignore($category?->id),
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'عنوان دسته‌بندی',
            'slug' => 'نامک',
        ];
    }
}
