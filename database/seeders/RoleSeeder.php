<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // ایجاد یا به‌روزرسانی سه نقش اصلی
            foreach (RoleName::cases() as $role) {
                Role::updateOrCreate(
                    ['name' => $role->value],
                    ['display_name' => $role->label()]
                );
            }

            $userRole = Role::where('name', RoleName::USER->value)
                ->firstOrFail();

            // انتقال کاربران نقش‌های قدیمی به نقش user
            $oldRoles = Role::whereIn('name', ['mentor', 'student'])->get();

            foreach ($oldRoles as $oldRole) {
                $updateData = [
                    'role_id' => $userRole->id,
                ];

                if ($oldRole->name === 'mentor') {
                    $updateData['is_teacher'] = true;
                }

                DB::table('users')
                    ->where('role_id', $oldRole->id)
                    ->update($updateData);

                $oldRole->delete();
            }
        });
    }
}
