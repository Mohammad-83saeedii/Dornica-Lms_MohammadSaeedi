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
        $user = Role::where('name', RoleName::USER->value)->firstOrFail();

        $users = [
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
