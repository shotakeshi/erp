<?php

namespace App\Models;

use App\Enums\ActivityModule;
use App\Enums\LeaveApplicationStatus;
use App\Traits\LogsActivity;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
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
     * Người dùng có thể xem danh sách đơn nghỉ phép theo các quy tắc sau:
     *
     * - Super Admin và người có quyền `leave_applications.view_all`:
     *   Được xem tất cả đơn nghỉ phép.
     *
     * - Người có quyền `leave_applications.view_subordinates`:
     *   Được xem đơn nghỉ phép của chính mình và các nhân viên
     *   báo cáo trực tiếp cho mình (dựa trên `employees.reporting_manager_id`).
     *
     * - Những người dùng còn lại:
     *   Chỉ được xem đơn nghỉ phép của chính mình.
     *
     * - Người dùng không có hồ sơ nhân viên (employee record):
     *   Không được xem đơn nghỉ phép nào, trừ khi có quyền xem tất cả.
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isSuperAdmin() || $user->can('leave_applications.view_all')) {
            return $query;
        }

        $employee = $user->employee;
        if ($employee === null) {
            return $query->whereKey([]);
        }

        if (! $user->can('leave_applications.view_subordinates')) {
            return $query->where('employee_id', $employee->getKey());
        }

        return $query->where(fn (Builder $query) => $query
            ->where('employee_id', $employee->getKey())
            ->orWhereHas(
                'employee',
                fn (Builder $query) => $query->where('reporting_manager_id', $employee->getKey())
            ));
    }

    /**
     * Người dùng có thể duyệt các đơn nghỉ phép đang ở trạng thái Pending:
     *
     * - Người có quyền duyệt tất cả đơn nghỉ phép:
     *   Được duyệt tất cả đơn Pending, ngoại trừ đơn do chính mình tạo.
     *
     * - Những người còn lại có quyền `leave_applications.approve`:
     *   Chỉ được duyệt đơn Pending của các nhân viên báo cáo trực tiếp cho mình
     *   (dựa trên `employees.reporting_manager_id`).
     *
     * - Không ai được duyệt đơn nghỉ phép do chính mình tạo.
     *
     * - Các trường hợp không được phép duyệt bất kỳ đơn nào:
     *   + Tài khoản không hoạt động
     *   + Người dùng không có hồ sơ nhân viên
     *   + Người dùng không có quyền `leave_applications.approve`.
     */
    public function scopeAwaitingApprovalBy(Builder $query, User $user): Builder
    {
        $approver = $user->employee;
        if ($approver === null || ! $user->can('leave_applications.approve')) {
            return $query->whereKey([]);
        }

        return $query
            ->where('status', LeaveApplicationStatus::PENDING)
            ->where('employee_id', '!=', $approver->getKey())
            ->when(! $user->canApproveAllLeave(),
                fn (Builder $query) => $query->whereHas(
                    'employee',
                    fn (Builder $query) => $query->where('reporting_manager_id', $approver->getKey())
                )
            );
    }

    public function scopeSubmittedBy(Builder $query, User $user): Builder
    {
        $employee = $user->employee;
        if ($employee === null) {
            return $query->whereKey([]);
        }

        return $query->where('employee_id', $employee->getKey());
    }

    /**
     * Approved leave covering the date.
     */
    public function scopeApprovedOn(Builder $query, CarbonInterface $date): Builder
    {
        return $query->approvedBetween($date, $date);
    }

    /**
     * Approved leave covering at least one day of the period.
     */
    public function scopeApprovedBetween(Builder $query, CarbonInterface $from, CarbonInterface $to): Builder
    {
        return $query
            ->where('status', LeaveApplicationStatus::APPROVED)
            ->whereDate('start_date', '<=', $to)
            ->whereDate('end_date', '>=', $from);
    }

    public static function sessionOf(Collection $applications): string
    {
        $sessions = $applications->pluck('half_day_session')->unique();

        if ($applications->contains('is_half_day', false) || $sessions->count() > 1) {
            return 'full_day';
        }

        return $sessions->first();
    }

    public function getDaysUntilStartAttribute(): int
    {
        return (int) today()->diffInDays($this->start_date->copy()->startOfDay(), false);
    }
}
