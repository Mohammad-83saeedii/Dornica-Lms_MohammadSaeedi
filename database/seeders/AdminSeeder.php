<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            [
                'first_name' => 'مدیر کل',
                'last_name' => 'سیستم',
                'email' => 'superadmin@dornica.test',
                'role' => RoleName::SUPER_ADMIN->value,
            ],
            [
                'first_name' => 'مدیر',
                'last_name' => 'محتوا',
                'email' => 'admin@dornica.test',
                'role' => RoleName::ADMIN->value,
            ],
        ];

        foreach ($admins as $data) {
            // رمز را ساده بدهید؛ cast از نوع hashed در مدل Admin آن را هش می‌کند
            Admin::updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'password' => 'password',
                    'is_active' => true,
                ])
            );
        }
    }
}
