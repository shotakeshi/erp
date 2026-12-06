<?php

namespace App\Enums;

enum ActivityAction: string
{
    case CREATE = 'create';
    case UPDATE = 'update';
    case DELETE = 'delete';
    case RESTORE = 'restore';
    case LOGIN = 'login';
    case LOGOUT = 'logout';

    public function label(): string
    {
        return __('site.activity_logs.actions.'.$this->value);
    }

    public function icon(): string
    {
        return match ($this) {
            self::CREATE => 'mdi-plus-circle-outline',
            self::UPDATE => 'mdi-pencil-outline',
            self::DELETE => 'mdi-trash-can-outline',
            self::RESTORE => 'mdi-restore',
            self::LOGIN => 'mdi-login',
            self::LOGOUT => 'mdi-logout',
        };
    }

    public function iconClass(): string
    {
        return match ($this) {
            self::CREATE => 'bg-soft-success',
            self::UPDATE => 'bg-soft-primary',
            self::DELETE => 'bg-soft-danger',
            self::RESTORE => 'bg-soft-warning',
            self::LOGIN => 'bg-soft-info',
            self::LOGOUT => 'bg-soft-secondary',
        };
    }
}
