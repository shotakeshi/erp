<?php

namespace App\Services;

use App\Enums\ContractType;
use App\Enums\LeaveApplicationStatus;
use App\Enums\LeaveTransactionType;
use App\Models\Employee;
use App\Models\LeaveApplication;
use App\Models\LeaveBalance;
use App\Models\LeavePolicy;
use App\Models\LeaveTransaction;
use App\Models\LeaveType;
use App\Models\User;
use App\Notifications\Channels\ChatWorkChannel;
use App\Notifications\DailyLeaveSummary;
use App\Notifications\LeaveApplicationApproved;
use App\Notifications\LeaveApplicationCancelled;
use App\Notifications\LeaveApplicationRejected;
use App\Notifications\LeaveApplicationSubmitted;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class LeaveService extends BaseService
{
    private const HALF_DAY = 0.5;

    public function create(array $leave, User $user): LeaveApplication
    {
        return DB::transaction(function () use ($leave, $user): LeaveApplication {
            if (! $user->canApplyLeaveForOthers() && $user->employee?->getKey() !== (int) $leave['employee_id']) {
                $this->fail(__('site.leave_applications.apply_for_others_not_allowed'));
            }

            $employee = Employee::active()->find($leave['employee_id']);
            if ($employee === null) {
                $this->fail(__('site.leave_applications.employee_not_active'));
            }

            if (! $employee->teams()->whereKey($leave['team_id'])->exists()) {
                $this->fail(__('site.leave_applications.team_not_current'));
            }

            $leaveType = LeaveType::active()->find($leave['leave_type_id']);
            if ($leaveType === null) {
                $this->fail(__('site.leave_applications.leave_type_not_active'));
            }

            $halfDaySession = $leave['is_half_day'] ? $leave['half_day_session'] : null;

            if ($leave['is_half_day'] && ! $leaveType->allow_half_day) {
                $this->fail(__('site.leave_applications.half_day_not_allowed'));
            }

            if (Carbon::parse($leave['start_date'])->year !== Carbon::parse($leave['end_date'])->year) {
                $this->fail(__('site.leave_applications.spans_multiple_years'));
            }

            $workingDays = $this->countWorkingDays($leave['start_date'], $leave['end_date']);
            if ($workingDays === 0) {
                $this->fail(__('site.leave_applications.no_working_days'));
            }

            if ($this->hasOverlappingApplication($employee, $leave['start_date'], $leave['end_date'], $halfDaySession)) {
                $this->fail(__('site.leave_applications.overlapping_application'));
            }

            $leaveApplication = LeaveApplication::create([
                ...$leave,
                'half_day_session' => $halfDaySession,
                'days' => $leave['is_half_day'] ? self::HALF_DAY : $workingDays,
                'status' => LeaveApplicationStatus::PENDING,
            ]);

            $leaveApplication->load(['employee', 'team', 'leaveType']);

            Notification::route(ChatWorkChannel::class, config('notifications.chatwork.rooms.leave'))
                ->notify(new LeaveApplicationSubmitted($leaveApplication, $this->chatWorkRecipients($leaveApplication)));

            return $leaveApplication;
        });
    }

    public function approve(LeaveApplication $leaveApplication, User $user): void
    {
        DB::transaction(function () use ($leaveApplication, $user): void {
            $approver = $this->approverFor($user);
            $leaveApplication = $this->lockApplication($leaveApplication);

            if ($leaveApplication->status != LeaveApplicationStatus::PENDING) {
                $this->fail(__('site.leave_applications.not_pending'));
            }

            $this->authorizeAction($user, 'approve', $leaveApplication);

            if ($leaveApplication->leaveType->deduct_from_balance) {
                $this->deductBalance($leaveApplication, $user);
            }

            $leaveApplication->update([
                'status' => LeaveApplicationStatus::APPROVED,
                'approved_by' => $approver->getKey(),
                'approved_at' => now(),
            ]);

            $leaveApplication->load(['employee', 'team', 'leaveType', 'approver']);

            Notification::route(ChatWorkChannel::class, config('notifications.chatwork.rooms.leave'))
                ->notify(new LeaveApplicationApproved($leaveApplication, $this->chatWorkRecipients($leaveApplication)));
        });
    }

    public function reject(LeaveApplication $leaveApplication, User $user, string $reason): void
    {
        DB::transaction(function () use ($leaveApplication, $user, $reason): void {
            $approver = $this->approverFor($user);
            $leaveApplication = $this->lockApplication($leaveApplication);

            if ($leaveApplication->status != LeaveApplicationStatus::PENDING) {
                $this->fail(__('site.leave_applications.not_pending'));
            }

            $this->authorizeAction($user, 'reject', $leaveApplication);

            $leaveApplication->update([
                'status' => LeaveApplicationStatus::REJECTED,
                'approved_by' => $approver->getKey(),
                'approved_at' => now(),
                'rejection_reason' => $reason,
            ]);

            $leaveApplication->load(['employee', 'team', 'leaveType', 'approver']);

            Notification::route(ChatWorkChannel::class, config('notifications.chatwork.rooms.leave'))
                ->notify(new LeaveApplicationRejected($leaveApplication, $this->chatWorkRecipients($leaveApplication)));
        });
    }

    public function cancel(LeaveApplication $leaveApplication, User $user): void
    {
        DB::transaction(function () use ($leaveApplication, $user): void {
            $canceller = $this->approverFor($user);
            $leaveApplication = $this->lockApplication($leaveApplication);

            if (! in_array($leaveApplication->status, [LeaveApplicationStatus::PENDING, LeaveApplicationStatus::APPROVED], true)) {
                $this->fail(__('site.leave_applications.not_cancellable'));
            }

            $this->authorizeAction($user, 'cancel', $leaveApplication);

            if ($leaveApplication->status == LeaveApplicationStatus::APPROVED) {
                $this->refundBalance($leaveApplication, $user);
            }

            $leaveApplication->update([
                'status' => LeaveApplicationStatus::CANCELLED,
                'cancelled_by' => $canceller->getKey(),
                'cancelled_at' => now(),
            ]);

            $leaveApplication->load(['employee', 'team', 'leaveType', 'canceller']);

            Notification::route(ChatWorkChannel::class, config('notifications.chatwork.rooms.leave'))
                ->notify(new LeaveApplicationCancelled($leaveApplication, $this->chatWorkRecipients($leaveApplication)));
        });
    }

    /**
     * Deduct the approved days from the balance of the year the leave is taken in.
     * Approval fails when that balance is missing or insufficient.
     */
    private function deductBalance(LeaveApplication $leaveApplication, User $user): void
    {
        $year = $leaveApplication->start_date->year;
        $balance = LeaveBalance::query()
            ->where('employee_id', $leaveApplication->employee_id)
            ->where('leave_type_id', $leaveApplication->leave_type_id)
            ->where('year', $year)
            ->lockForUpdate()
            ->first();

        $days = (float) $leaveApplication->days;
        $remaining = (float) ($balance?->remaining ?? 0);

        if ($balance === null || $remaining < $days) {
            $this->fail(__('site.leave_applications.insufficient_balance', [
                'year' => $year,
                'remaining' => $remaining,
                'days' => $days,
            ]));
        }

        $balance->decrement('remaining', $days);

        LeaveTransaction::query()->create([
            'employee_id' => $leaveApplication->employee_id,
            'leave_type_id' => $leaveApplication->leave_type_id,
            'year' => $year,
            'application_id' => $leaveApplication->getKey(),
            'transaction_type' => LeaveTransactionType::USAGE,
            'days' => -$days,
            'created_by' => $user->getKey(),
        ]);
    }

    /**
     * Restore the days deducted on approval, recorded as a reversal of the original usage.
     * Applications approved without a deduction have nothing to refund.
     */
    private function refundBalance(LeaveApplication $leaveApplication, User $user): void
    {
        $usage = LeaveTransaction::query()
            ->where('application_id', $leaveApplication->getKey())
            ->where('transaction_type', LeaveTransactionType::USAGE)
            ->first();

        if ($usage === null) {
            return;
        }

        $days = -(float) $usage->days;

        LeaveBalance::query()
            ->where('employee_id', $usage->employee_id)
            ->where('leave_type_id', $usage->leave_type_id)
            ->where('year', $usage->year)
            ->lockForUpdate()
            ->firstOrFail()
            ->increment('remaining', $days);

        LeaveTransaction::query()->create([
            'employee_id' => $usage->employee_id,
            'leave_type_id' => $usage->leave_type_id,
            'year' => $usage->year,
            'application_id' => $leaveApplication->getKey(),
            'reversal_of_id' => $usage->getKey(),
            'transaction_type' => LeaveTransactionType::REVERSAL,
            'days' => $days,
            'created_by' => $user->getKey(),
        ]);
    }

    /**
     * Re-read the application under a row lock so concurrent approve/reject/cancel
     * requests check and change its status one at a time.
     */
    private function lockApplication(LeaveApplication $leaveApplication): LeaveApplication
    {
        return LeaveApplication::query()
            ->lockForUpdate()
            ->findOrFail($leaveApplication->getKey());
    }

    private function authorizeAction(User $user, string $ability, LeaveApplication $leaveApplication): void
    {
        if ($user->cannot($ability, $leaveApplication)) {
            $this->fail(__('site.leave_applications.not_authorized'));
        }
    }

    private function approverFor(User $user): Employee
    {
        $approver = $user->employee;
        if ($approver === null) {
            $this->fail(__('site.leave_applications.approver_not_employee'));
        }

        return $approver;
    }

    private function countWorkingDays(string $startDate, string $endDate): int
    {
        return collect(CarbonPeriod::create($startDate, $endDate))
            ->filter(fn (Carbon $date): bool => $date->isWeekday())
            ->count();
    }

    /**
     * Pending or approved applications block any overlapping date,
     * except a half day in the other session of the same day.
     */
    private function hasOverlappingApplication(
        Employee $employee,
        string $startDate,
        string $endDate,
        ?string $halfDaySession
    ): bool {
        return LeaveApplication::query()
            ->where('employee_id', $employee->getKey())
            ->whereIn('status', [LeaveApplicationStatus::PENDING, LeaveApplicationStatus::APPROVED])
            ->whereDate('start_date', '<=', $endDate)
            ->whereDate('end_date', '>=', $startDate)
            ->when($halfDaySession !== null, fn (Builder $query) => $query->where(
                fn (Builder $query) => $query->where('is_half_day', false)
                    ->orWhere('half_day_session', $halfDaySession)
            ))
            ->exists();
    }

    /**
     * Record a manual grant, bonus or adjustment against the employee's balance for the given year.
     * Only active employees and balance-deducting leave types qualify, and the balance never goes negative.
     */
    public function adjust(Employee $employee, array $adjustment, User $user): LeaveTransaction
    {
        return DB::transaction(function () use ($employee, $adjustment, $user): LeaveTransaction {
            if (! Employee::active()->whereKey($employee->getKey())->exists()) {
                $this->fail(__('site.leave_balances.employee_not_active'));
            }

            $leaveType = LeaveType::findOrFail($adjustment['leave_type_id']);
            if (! $leaveType->deduct_from_balance) {
                $this->fail(__('site.leave_balances.leave_type_not_deductible'));
            }

            $balance = $this->lockBalance(
                $employee->getKey(),
                $leaveType->getKey(),
                (int) $adjustment['year']
            );

            $days = (float) $adjustment['days'];
            $remaining = (float) $balance->remaining;

            if ($remaining + $days < 0) {
                $this->fail(__('site.leave_balances.negative_balance', [
                    'remaining' => $remaining,
                    'days' => abs($days),
                ]));
            }

            $balance->increment('remaining', $days);

            return LeaveTransaction::create([
                'employee_id' => $employee->getKey(),
                'leave_type_id' => $leaveType->getKey(),
                'year' => $balance->year,
                'transaction_type' => LeaveTransactionType::from($adjustment['transaction_type']),
                'days' => $days,
                'note' => $adjustment['note'] ?? null,
                'created_by' => $user->getKey(),
            ]);
        });
    }

    /**
     * Lock the balance to ensure concurrent requests update it one at a time.
     * Create the balance if it does not exist, ensuring only one record exists
     * for each employee, leave type, and year, even when created concurrently.
     */
    private function lockBalance(int $employeeId, int $leaveTypeId, int $year): LeaveBalance
    {
        $keys = ['employee_id' => $employeeId, 'leave_type_id' => $leaveTypeId, 'year' => $year];

        $balance = LeaveBalance::query()->where($keys)->lockForUpdate()->first();
        if ($balance !== null) {
            return $balance;
        }

        $balance = LeaveBalance::query()->createOrFirst($keys, ['remaining' => 0]);

        return $balance->wasRecentlyCreated
            ? $balance
            : LeaveBalance::query()->whereKey($balance->getKey())->lockForUpdate()->firstOrFail();
    }

    /**
     * Credit the accruals due in the month starting at $periodStart under the governing leave policies.
     * Returns the number of employees credited, keyed by leave type code.
     */
    public function accrueForPeriod(CarbonInterface $periodStart): array
    {
        $period = $periodStart->format('Y-m');

        return $this->policiesForAccrual($periodStart)
            ->mapWithKeys(fn (LeavePolicy $policy): array => [
                $policy->leaveType->code => $this->processAccrual(
                    $this->eligibleEmployees(),
                    $policy->leaveType,
                    LeaveTransactionType::ACCRUAL,
                    (float) $policy->accrual_days,
                    $period,
                ),
            ])
            ->all();
    }

    /**
     * The newest policy in effect on $periodStart governs each leave type.
     * Accrual applies only to active, balance-deducting leave types with an
     * enabled accrual policy due for the given period.
     */
    private function policiesForAccrual(CarbonInterface $periodStart): Collection
    {
        return LeavePolicy::query()
            ->with('leaveType')
            ->whereDate('effective_from', '<=', $periodStart)
            ->where(fn ($query) => $query
                ->whereNull('effective_to')
                ->orWhereDate('effective_to', '>=', $periodStart))
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->get()
            ->unique('leave_type_id')
            ->filter(fn (LeavePolicy $policy): bool => $policy->is_accrual_enabled
                && (float) $policy->accrual_days > 0
                && $policy->accrual_frequency?->isAccrualMonth($periodStart)
                && $policy->leaveType->is_active
                && $policy->leaveType->deduct_from_balance);
    }

    /**
     * Grant the one-time seniority leave for $year to eligible employees who have completed
     * at least $minYears full years of service by January 1st and have never received it.
     * Returns the number of employees credited.
     */
    public function grantSeniority(LeaveType $leaveType, float $days, int $minYears, int $year): int
    {
        $yearStart = CarbonImmutable::create($year);
        $eligibleEmployees = $this->eligibleEmployees()
            ->whereDate('date_of_joining', '<=', $yearStart->subYears($minYears))
            ->whereDoesntHave(
                'leaveTransactions',
                fn ($query) => $query->where('transaction_type', LeaveTransactionType::SENIORITY)
            );

        return $this->processAccrual(
            $eligibleEmployees,
            $leaveType,
            LeaveTransactionType::SENIORITY,
            $days,
            (string) $year,
        );
    }

    /**
     * Employees eligible for automatic leave credits: active Permanent or Contract staff
     * whose account is not hidden (config app.hidden_account_emails).
     */
    private function eligibleEmployees(): Builder
    {
        return Employee::query()
            ->active()
            ->visible()
            ->whereIn('contract_type', [ContractType::PERMANENT, ContractType::CONTRACT]);
    }

    /**
     * Credit $days to each employee at most once per leave type, transaction type and period,
     * so repeated runs never credit twice. Returns the number of employees credited.
     */
    private function processAccrual(
        Builder $employees,
        LeaveType $leaveType,
        LeaveTransactionType $type,
        float $days,
        string $period
    ): int {
        $credited = 0;
        $employees
            ->whereDoesntHave('leaveTransactions', fn ($query) => $query
                ->where('leave_type_id', $leaveType->getKey())
                ->where('transaction_type', $type)
                ->where('period', $period))
            ->select('id')
            ->chunkById(200, function ($employees) use ($leaveType, $type, $days, $period, &$credited): void {
                foreach ($employees as $employee) {
                    if ($this->addLeaveToEmployee($employee->getKey(), $leaveType, $type, $days, $period)) {
                        $credited++;
                    }
                }
            });

        return $credited;
    }

    /**
     * Credit the days to the balance of the period's calendar year. Accruals within that year are
     * capped at the leave type's max_days_per_year (null means unlimited).
     * Returns false when nothing is credited.
     */
    private function addLeaveToEmployee(
        int $employeeId,
        LeaveType $leaveType,
        LeaveTransactionType $type,
        float $days,
        string $period): bool
    {
        $year = (int) substr($period, 0, 4);

        try {
            return DB::transaction(function () use ($employeeId, $leaveType, $type, $days, $period, $year): bool {
                if ($type === LeaveTransactionType::ACCRUAL && $leaveType->max_days_per_year !== null) {
                    $accruedThisYear = (float) LeaveTransaction::query()
                        ->where('employee_id', $employeeId)
                        ->where('leave_type_id', $leaveType->getKey())
                        ->where('transaction_type', LeaveTransactionType::ACCRUAL)
                        ->where('year', $year)
                        ->sum('days');

                    $days = min($days, (float) $leaveType->max_days_per_year - $accruedThisYear);

                    if ($days <= 0) {
                        return false;
                    }
                }

                LeaveTransaction::create([
                    'employee_id' => $employeeId,
                    'leave_type_id' => $leaveType->getKey(),
                    'year' => $year,
                    'transaction_type' => $type,
                    'days' => $days,
                    'period' => $period,
                ]);

                LeaveBalance::query()
                    ->firstOrCreate(
                        ['employee_id' => $employeeId, 'leave_type_id' => $leaveType->getKey(), 'year' => $year],
                        ['remaining' => 0],
                    )
                    ->increment('remaining', $days);

                return true;
            });
        } catch (UniqueConstraintViolationException) {
            return false;
        }
    }

    /**
     * Queue the ChatWork summary of approved leave covering the date, mentioning HR
     * Returns the number of employees on leave.
     */
    public function sendDailyLeaveSummary(CarbonImmutable $date): int
    {
        $applications = LeaveApplication::query()
            ->where('status', LeaveApplicationStatus::APPROVED)
            ->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date)
            ->with([
                'employee:id,first_name,last_name',
                'team:id,name'
            ])
            ->get();

        $accounts = config('notifications.chatwork.accounts');
        $recipients = $this->activeHr()
            ->map(fn (Employee $hr): ?array => $accounts[strtolower($hr->email)] ?? null)
            ->filter()
            ->unique('account_id')
            ->values()
            ->all();

        Notification::route(ChatWorkChannel::class, config('notifications.chatwork.rooms.leave'))
            ->notify(new DailyLeaveSummary($date, $applications, $recipients));

        return $applications->unique('employee_id')->count();
    }

    private function activeHr(): Collection
    {
        return Employee::active()
            ->whereIn('email', config('notifications.chatwork.hr_emails'))
            ->get();
    }

    private function chatWorkRecipients(LeaveApplication $leaveApplication): array
    {
        $accounts = config('notifications.chatwork.accounts');
        $employee = $leaveApplication->employee;
        $hrEmails = config('notifications.chatwork.hr_emails');
        $isHr = in_array(strtolower($employee->email), $hrEmails);

        $directManager = $employee->reportingManager()->active()
            ->with(['reportingManager' => fn ($query) => $query->active()])
            ->first();

        return collect([$directManager, $directManager?->reportingManager])
            ->filter()
            ->merge($this->activeHr())
            ->reject(fn (Employee $recipient): bool => ! $isHr && $recipient->is($employee))
            ->map(fn (Employee $recipient): ?array => $accounts[strtolower($recipient->email)] ?? null)
            ->filter()
            ->unique('account_id')
            ->values()
            ->all();
    }
}
