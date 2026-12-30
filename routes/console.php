<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('leave:accrue-monthly')
    ->monthlyOn(1, '00:05')
    ->withoutOverlapping();

Schedule::command('leave:grant-seniority')
    ->dailyAt('00:10')
    ->withoutOverlapping();

Schedule::command('leave:carry-forward')
    ->yearlyOn(1, 1, '00:15')
    ->withoutOverlapping();

Schedule::command('leave:expire-carry-forward')
    ->dailyAt('00:20')
    ->withoutOverlapping();

Schedule::command('leave:notify-daily-summary')
    ->weekdays()
    ->at('07:30')
    ->withoutOverlapping();
