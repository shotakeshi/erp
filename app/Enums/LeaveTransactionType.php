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
}
