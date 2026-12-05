<?php
// app/Enums/RoleName.php

namespace App\Enums;

enum RoleName: string
{
    case SUPER_ADMIN = 'super_admin';
    case ADMIN       = 'admin';
    case MENTOR      = 'mentor';   // یا 'teacher'
    case STUDENT     = 'student';

    public function label(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'مدیر کل',
            self::ADMIN       => 'مدیر',
            self::MENTOR      => 'مدرس',
            self::STUDENT     => 'دانشجو',
        };
    }
}
