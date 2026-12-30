<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveBalance extends Model
{
    protected $fillable = [
        'employee_id',
        'leave_type_id',
        'year',
        'remaining',
        'carry_forward',
        'carry_forward_expires_at',
    ];

    protected $casts = [
        'year' => 'integer',
        'remaining' => 'decimal:2',
        'carry_forward' => 'decimal:2',
        'carry_forward_expires_at' => 'date',
    ];

    /**
     * Last day in $year on which days carried from the previous year can be used.
     */
    public static function carryForwardExpiryDate(int $year): CarbonImmutable
    {
        return CarbonImmutable::parse($year.'-'.config('leave.carry_forward.expires_on'));
    }

    /**
     * Carried days that can still be used today.
     */
    public function usableCarryForward(): float
    {
        if ($this->carry_forward_expires_at === null || today()->gt($this->carry_forward_expires_at)) {
            return 0.0;
        }

        return (float) $this->carry_forward;
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class)->withTrashed();
    }

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }
}
