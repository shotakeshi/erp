<?php

namespace App\Models;

use App\Enums\ActivityModule;
use App\Enums\LeaveApplicationStatus;
use App\Enums\UserStatus;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveApplication extends Model
{
    use LogsActivity;

    public const ACTIVITY_MODULE = ActivityModule::LEAVE_APPLICATION;

    protected $fillable = [
        'employee_id',
        'team_id',
        'leave_type_id',
        'start_date',
        'end_date',
        'days',
        'is_half_day',
        'half_day_session',
        'reason',
        'status',
        'rejection_reason',
        'approved_by',
        'cancelled_by',
        'approved_at',
        'cancelled_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'days' => 'decimal:2',
        'is_half_day' => 'boolean',
        'status' => LeaveApplicationStatus::class,
        'approved_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    protected $attributes = [
        'is_half_day' => false,
        'status' => 'pending',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class)->withTrashed();
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class)->withTrashed();
    }

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'approved_by')->withTrashed();
    }

    public function canceller(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'cancelled_by')->withTrashed();
    }

    /**
     * Pending applications the user may approve: all of them for users who can approve all leave,
     * otherwise those of their direct reports, excluding their own.
     * Inactive users and users without an employee record may approve none.
     */
    public function scopeAwaitingApprovalBy(Builder $query, User $user): Builder
    {
        $approver = $user->employee;

        if ($user->status !== UserStatus::ACTIVE || $approver === null) {
            return $query->whereKey([]);
        }

        return $query
            ->where('status', LeaveApplicationStatus::PENDING)
            ->when(! $user->canApproveAllLeave(), fn (Builder $query) => $query
                ->where('employee_id', '!=', $approver->getKey())
                ->whereHas(
                    'employee',
                    fn (Builder $query) => $query->where('reporting_manager_id', $approver->getKey())
                ));
    }

    public function scopeSubmittedBy(Builder $query, User $user): Builder
    {
        $employee = $user->employee;

        if ($employee === null) {
            return $query->whereKey([]);
        }

        return $query->where('employee_id', $employee->getKey());
    }

    public function getDaysUntilStartAttribute(): int
    {
        return (int) today()->diffInDays($this->start_date->copy()->startOfDay(), false);
    }

    public function getWaitingDaysAttribute(): int
    {
        return (int) $this->created_at->copy()->startOfDay()->diffInDays(today());
    }
}
