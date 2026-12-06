<?php

namespace App\Enums;

enum ActivityModule: string
{
    case AUTH = 'auth';
    case USER = 'user';
    case EMPLOYEE = 'employee';
    case DEPARTMENT = 'department';
    case POSITION = 'position';
    case TEAM = 'team';
    case PROJECT = 'project';
    case LEAVE_TYPE = 'leave_type';
    case LEAVE_POLICY = 'leave_policy';
    case LEAVE_APPLICATION = 'leave_application';

    public function label(): string
    {
        return __('site.activity_logs.modules.'.$this->value);
    }
}
