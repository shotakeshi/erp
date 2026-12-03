<?php

namespace App\Console\Commands;

use App\Models\LeaveType;
use App\Services\LeaveBalanceService;
use Illuminate\Console\Command;

class GrantSeniorityLeave extends Command
{
    protected $signature = 'leave:grant-seniority
                            {--year= : Year to grant for (as of January 1st), defaults to the current year}';

    protected $description = 'Grant the one-time seniority leave to employees past the configured years of service';

    public function handle(LeaveBalanceService $leaveBalanceService): int
    {
        $year = $this->option('year') ?? (string) now()->year;

        if (! preg_match('/^\d{4}$/', $year)) {
            $this->error("Invalid year [{$year}], expected Y.");

            return self::FAILURE;
        }

        $leaveTypeCode = config('leave.seniority.leave_type_code');
        $leaveType = LeaveType::query()
            ->active()
            ->where('code', $leaveTypeCode)
            ->where('deduct_from_balance', true)
            ->first();

        if (! $leaveType) {
            $this->error("No active balance-deducting leave type with code [{$leaveTypeCode}].");

            return self::FAILURE;
        }

        $credited = $leaveBalanceService->grantSeniority(
            $leaveType,
            (float) config('leave.seniority.days'),
            (int) config('leave.seniority.min_years'),
            (int) $year,
            config('leave.excluded_emails', []),
        );

        $this->info("{$leaveType->code}: granted seniority leave to {$credited} employee(s) for {$year}.");

        return self::SUCCESS;
    }
}
