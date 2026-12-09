<?php

namespace App\Enums;

use Carbon\CarbonInterface;

enum LeaveAccrualFrequency: string
{
    case MONTHLY = 'monthly';
    case QUARTERLY = 'quarterly';
    case YEARLY = 'yearly';

    public function label(): string
    {
        return __('site.leave_policies.frequencies.'.$this->value);
    }

    /**
     * Whether accrual is due in the given month: every month for monthly,
     * January, April, July and October for quarterly, and January for yearly.
     */
    public function isAccrualMonth(CarbonInterface $month): bool
    {
        return match ($this) {
            self::MONTHLY => true,
            self::QUARTERLY => $month->month % 3 === 1,
            self::YEARLY => $month->month === 1,
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $frequency) => [$frequency->value => $frequency->label()])
            ->toArray();
    }
}
