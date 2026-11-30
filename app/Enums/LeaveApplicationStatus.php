<?php

namespace App\Enums;

enum LeaveApplicationStatus: string
{
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return __('site.leave_applications.statuses.'.$this->value);
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::PENDING => 'badge badge-soft-warning',
            self::APPROVED => 'badge badge-soft-success',
            self::REJECTED => 'badge badge-soft-danger',
            self::CANCELLED => 'badge badge-soft-dark',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $status) => [$status->value => $status->label()])
            ->toArray();
    }
}
