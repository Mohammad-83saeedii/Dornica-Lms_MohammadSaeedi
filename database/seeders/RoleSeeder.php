<?php
// database/seeders/RoleSeeder.php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => RoleName::SUPER_ADMIN->value, 'display_name' => 'مدیر کل'],
            ['name' => RoleName::ADMIN->value,       'display_name' => 'مدیر'],
            ['name' => RoleName::MENTOR->value,      'display_name' => 'مدرس'],
            ['name' => RoleName::STUDENT->value,     'display_name' => 'دانشجو'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role['name']], $role);
        }
    }
}
