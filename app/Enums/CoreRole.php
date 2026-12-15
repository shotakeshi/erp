<?php

namespace App\Enums;

enum CoreRole: string
{
    case ADMIN = 'Admin';
    case HR_MANAGER = 'HR Manager';
    case MANAGER = 'Manager';
    case LEADER = 'Leader';
    case EMPLOYEE = 'Employee';

    public static function isCore(string $roleName): bool
    {
        return self::tryFrom($roleName) !== null;
    }
}
