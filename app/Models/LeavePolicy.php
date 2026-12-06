<?php

namespace App\Models;

use App\Enums\ActivityModule;
use App\Enums\LeaveAccrualFrequency;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeavePolicy extends Model
{
    use LogsActivity;

    public const ACTIVITY_MODULE = ActivityModule::LEAVE_POLICY;

    protected $fillable = [
        'leave_type_id',
        'name',
        'description',
        'is_accrual_enabled',
        'accrual_days',
        'accrual_frequency',
        'effective_from',
        'effective_to',
    ];

    protected $casts = [
        'is_accrual_enabled' => 'boolean',
        'accrual_days' => 'decimal:2',
        'accrual_frequency' => LeaveAccrualFrequency::class,
        'effective_from' => 'date',
        'effective_to' => 'date',
    ];

    protected $attributes = [
        'is_accrual_enabled' => false,
        'accrual_days' => 0,
    ];

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }
}
