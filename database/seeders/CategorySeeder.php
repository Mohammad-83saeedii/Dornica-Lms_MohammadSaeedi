<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'title' => 'برنامه‌نویسی',
                'slug' => 'programming',
            ],
            [
                'title' => 'طراحی وب',
                'slug' => 'web-design',
            ],
            [
                'title' => 'گرافیک و طراحی',
                'slug' => 'graphic-design',
            ],
            [
                'title' => 'کسب‌وکار',
                'slug' => 'business',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                ['title' => $category['title']]
            );
        }
    }
}
