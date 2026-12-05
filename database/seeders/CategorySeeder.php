<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['title' => 'برنامه‌نویسی', 'slug' => 'programming'],
            ['title' => 'طراحی گرافیک', 'slug' => 'graphic-design'],
            ['title' => 'دیجیتال مارکتینگ', 'slug' => 'digital-marketing'],
            ['title' => 'زبان انگلیسی', 'slug' => 'english-language'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
