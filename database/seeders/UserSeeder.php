<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = Role::where('name', RoleName::SUPER_ADMIN->value)->firstOrFail();
        $admin = Role::where('name', RoleName::ADMIN->value)->firstOrFail();
        $user = Role::where('name', RoleName::USER->value)->firstOrFail();

        $users = [
            [
                'role_id' => $superAdmin->id,
                'first_name' => 'مدیر کل',
                'last_name' => 'سیستم',
                'email' => 'superadmin@dornica.test',
                'mobile' => '09120000001',
                'is_teacher' => false,
            ],
            [
                'role_id' => $admin->id,
                'first_name' => 'مدیر',
                'last_name' => 'سایت',
                'email' => 'admin@dornica.test',
                'mobile' => '09120000002',
                'is_teacher' => false,
            ],
            [
                'role_id' => $user->id,
                'first_name' => 'علی',
                'last_name' => 'رضایی',
                'email' => 'mentor@dornica.test',
                'mobile' => '09120000003',
                'is_teacher' => true,
            ],
            [
                'role_id' => $user->id,
                'first_name' => 'سارا',
                'last_name' => 'محمدی',
                'email' => 'student@dornica.test',
                'mobile' => '09120000004',
                'is_teacher' => false,
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'password' => Hash::make('password'),
                ])
            );
        }
    }
}
