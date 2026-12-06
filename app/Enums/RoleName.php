<?php

namespace App\Enums;

enum RoleName: string
{
    case SUPER_ADMIN = 'super_admin';
    case ADMIN = 'admin';
    case USER = 'user';

    public function label(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'مدیر کل',
            self::ADMIN => 'مدیر محتوا',
            self::USER => 'کاربر',
        };
    }
}
