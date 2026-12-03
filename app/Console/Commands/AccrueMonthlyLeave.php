<?php

namespace App\Console\Commands;

use App\Services\LeaveBalanceService;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;

class AccrueMonthlyLeave extends Command
{
    protected $signature = 'leave:accrue-monthly
                            {--period= : Accrual month in Y-m format, defaults to the current month}';

    protected $description = 'Credit leave accruals due this month according to the leave policies';

    public function handle(LeaveBalanceService $leaveBalanceService): int
    {
        $period = $this->option('period') ?? now()->format('Y-m');

        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $period)) {
            $this->error("Invalid period [{$period}], expected Y-m.");

            return self::FAILURE;
        }

        $credited = $leaveBalanceService->accrueForPeriod(
            CarbonImmutable::createFromFormat('!Y-m', $period),
            config('leave.excluded_emails', []),
        );

        if ($credited === []) {
            $this->info("No leave policy accrues in {$period}.");
        }

        foreach ($credited as $leaveTypeCode => $count) {
            $this->info("{$leaveTypeCode}: credited {$count} employee(s) for {$period}.");
        }

        return self::SUCCESS;
    }
}
