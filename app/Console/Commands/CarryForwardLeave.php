<?php

namespace App\Console\Commands;

use App\Models\LeaveBalance;
use App\Services\LeaveService;
use Illuminate\Console\Command;

class CarryForwardLeave extends Command
{
    protected $signature = 'leave:carry-forward
                            {--year= : Finished year to carry leave from, defaults to the previous year}';

    protected $description = 'Carry the unused leave of a finished year forward to the next year';

    public function handle(LeaveService $leaveService): int
    {
        $year = $this->option('year') ?? (string) (now()->year - 1);

        if (! preg_match('/^\d{4}$/', $year)) {
            $this->error("Invalid year [{$year}], expected Y.");

            return self::FAILURE;
        }

        $year = (int) $year;
        $nextYear = $year + 1;

        if ($year >= now()->year) {
            $this->error("Year [{$year}] has not finished yet.");

            return self::FAILURE;
        }

        $expiryDate = LeaveBalance::carryForwardExpiryDate($nextYear);

        if (today()->gt($expiryDate)) {
            $this->error("Leave carried from {$year} already expired on {$expiryDate->toDateString()}.");

            return self::FAILURE;
        }

        $carried = $leaveService->carryForwardFrom($year);

        if ($carried === []) {
            $this->info('No leave type allows carry forward.');
        }

        foreach ($carried as $leaveTypeCode => $count) {
            $this->info("{$leaveTypeCode}: carried forward leave of {$count} employee(s) from {$year} to {$nextYear}.");
        }

        return self::SUCCESS;
    }
}
