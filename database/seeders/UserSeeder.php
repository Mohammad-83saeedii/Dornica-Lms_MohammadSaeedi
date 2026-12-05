<?php
// database/seeders/UserSeeder.php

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
        $admin      = Role::where('name', RoleName::ADMIN->value)->firstOrFail();
        $mentor     = Role::where('name', RoleName::MENTOR->value)->firstOrFail();
        $student    = Role::where('name', RoleName::STUDENT->value)->firstOrFail();

        $users = [
            [
                'role_id'    => $superAdmin->id,
                'first_name' => 'مدیر کل',
                'last_name'  => 'سیستم',
                'email'      => 'superadmin@dornica.test',
                'mobile'     => '09120000001',
            ],
            [
                'role_id'    => $admin->id,
                'first_name' => 'مدیر',
                'last_name'  => 'سایت',
                'email'      => 'admin@dornica.test',
                'mobile'     => '09120000002',
            ],
            [
                'role_id'    => $mentor->id,
                'first_name' => 'علی',
                'last_name'  => 'رضایی',
                'email'      => 'mentor@dornica.test',
                'mobile'     => '09120000003',
            ],
            [
                'role_id'    => $student->id,
                'first_name' => 'سارا',
                'last_name'  => 'محمدی',
                'email'      => 'student@dornica.test',
                'mobile'     => '09120000004',
            ],
        ];

        foreach ($users as $data) {
            User::firstOrCreate(
                ['email' => $data['email']],
                array_merge($data, ['password' => Hash::make('password')])
            );
        }
    }
}
