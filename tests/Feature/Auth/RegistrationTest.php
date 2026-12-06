<?php

/**
 * تست موفقیت فرایند ثبت‌نام کاربر در Dornica LMS
 */

namespace Tests\Feature\Auth;

use App\Enums\RoleName;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_successfully(): void
    {
        Role::create([
            'name' => RoleName::USER->value,
            'display_name' => 'کاربر',
        ]);

        $response = $this->post('/register', [
            'first_name' => 'علی',
            'last_name' => 'محمدی',
            'email' => 'ali@example.com',
            'mobile' => '09123456789',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response->assertRedirect(route('home'));

        $this->assertDatabaseHas('users', [
            'first_name' => 'علی',
            'last_name' => 'محمدی',
            'email' => 'ali@example.com',
            'mobile' => '09123456789',
        ]);

        $this->assertAuthenticated();
    }
}
