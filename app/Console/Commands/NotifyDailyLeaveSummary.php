<?php

namespace App\Console\Commands;

use App\Services\LeaveService;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class NotifyDailyLeaveSummary extends Command
{
    protected $signature = 'leave:notify-daily-summary
                            {--date= : Leave date in Y-m-d format, defaults to today}';

    protected $description = 'Send the ChatWork summary of employees on approved leave on the day, grouped by team';

    public function handle(LeaveService $leaveService): int
    {
        $date = $this->option('date') ?? today()->format('Y-m-d');

        if (Validator::make(['date' => $date], ['date' => 'date_format:Y-m-d'])->fails()) {
            $this->error("Invalid date [{$date}], expected Y-m-d.");

            return self::FAILURE;
        }

        $count = $leaveService->sendDailyLeaveSummary(CarbonImmutable::createFromFormat('!Y-m-d', $date));

        $this->info("Queued the leave summary for {$date}: {$count} employee(s) on leave.");

        return self::SUCCESS;
    }
}
