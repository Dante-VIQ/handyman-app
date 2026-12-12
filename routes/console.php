<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Day-before reminders for confirmed bookings, sent at 4 PM business time.
// Requires the standard scheduler cron entry: * * * * * php artisan schedule:run
Schedule::command('bookings:send-reminders')
    ->dailyAt('16:00')
    ->timezone(config('booking.timezone'));
