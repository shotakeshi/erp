<?php

namespace App\Models;

use App\Enums\ActivityModule;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeaveType extends Model
{
    use LogsActivity;

    public const ACTIVITY_MODULE = ActivityModule::LEAVE_TYPE;

    protected $fillable = [
        'name',
        'code',
        'description',
        'is_paid',
        'allow_half_day',
        'deduct_from_balance',
        'is_carry_forward',
        'max_carry_forward',
        'max_days_per_year',
        'is_active',
    ];

    protected $casts = [
        'is_paid' => 'boolean',
        'is_carry_forward' => 'boolean',
        'is_active' => 'boolean',
        'allow_half_day' => 'boolean',
        'deduct_from_balance' => 'boolean',
        'max_carry_forward' => 'decimal:2',
        'max_days_per_year' => 'decimal:2',
    ];

    protected $attributes = [
        'is_active' => false,
        'is_paid' => false,
        'allow_half_day' => false,
        'deduct_from_balance' => false,
        'is_carry_forward' => false,
        'max_carry_forward' => 0,
    ];
    
    public function leaveApplications(): HasMany
    {
        return $this->hasMany(LeaveApplication::class);
    }

    public function leaveBalances(): HasMany
    {
        return $this->hasMany(LeaveBalance::class);
    }

    public function leaveTransactions(): HasMany
    {
        return $this->hasMany(LeaveTransaction::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
