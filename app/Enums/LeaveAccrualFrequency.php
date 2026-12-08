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
     * Calendar schedule: monthly every month, quarterly in Jan/Apr/Jul/Oct, yearly in January.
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
