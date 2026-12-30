<?php

namespace App\Console\Commands;

use App\Services\LeaveService;
use Illuminate\Console\Command;

class ExpireCarryForwardLeave extends Command
{
    protected $signature = 'leave:expire-carry-forward';

    protected $description = 'Remove the carried leave that is past its expiry date';

    public function handle(LeaveService $leaveService): int
    {
        $expired = $leaveService->expireCarryForward();

        $this->info("Expired the carried leave of {$expired} balance(s).");

        return self::SUCCESS;
    }
}
