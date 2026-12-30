<?php

namespace App\Enums;

enum LeaveTransactionType: string
{
    case GRANT = 'grant';
    case BONUS = 'bonus';
    case ACCRUAL = 'accrual';
    case USAGE = 'usage';
    case ADJUSTMENT = 'adjustment';
    case REVERSAL = 'reversal';
    case SENIORITY = 'seniority';
    case CARRY_FORWARD = 'carry_forward';
    case EXPIRE = 'expire';

    /**
     * Types that count toward the days granted to a balance.
     */
    public static function grantedTypes(): array
    {
        return [
            self::GRANT,
            self::BONUS,
            self::ACCRUAL,
            self::SENIORITY,
            self::ADJUSTMENT,
            self::CARRY_FORWARD,
            self::EXPIRE,
        ];
    }

    /**
     * Types that count toward the days used from a balance.
     */
    public static function usedTypes(): array
    {
        return [self::USAGE, self::REVERSAL];
    }

    /**
     * Types HR may record manually on a balance.
     */
    public static function manualTypes(): array
    {
        return [self::GRANT, self::BONUS, self::ADJUSTMENT];
    }

    public function label(): string
    {
        return __('site.leave_balances.transaction_types.'.$this->value);
    }

    public static function values(array $types): array
    {
        return array_map(fn (self $type) => $type->value, $types);
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::GRANT => 'badge badge-soft-primary',
            self::BONUS => 'badge badge-soft-success',
            self::ACCRUAL => 'badge badge-soft-info',
            self::USAGE => 'badge badge-soft-danger',
            self::ADJUSTMENT => 'badge badge-soft-warning',
            self::REVERSAL => 'badge badge-soft-dark',
            self::SENIORITY => 'badge badge-soft-secondary',
            self::CARRY_FORWARD => 'badge badge-soft-info',
            self::EXPIRE => 'badge badge-soft-dark',
        };
    }

    public static function manualOptions(): array
    {
        return collect(self::manualTypes())
            ->mapWithKeys(fn (self $type) => [$type->value => $type->label()])
            ->toArray();
    }
}
