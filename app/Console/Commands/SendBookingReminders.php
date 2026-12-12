<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Services\BookingService;
use App\Services\EmailService;
use Illuminate\Console\Command;

class SendBookingReminders extends Command
{
    protected $signature = 'bookings:send-reminders';

    protected $description = "Email customers a reminder the day before their confirmed booking";

    public function handle(BookingService $bookings, EmailService $emails): int
    {
        if (! config('booking.reminder.enabled')) {
            return self::SUCCESS;
        }

        $tomorrow = $bookings->now()->addDay()->toDateString();
        $sent = 0;

        Booking::where('status', 'confirmed')
            ->whereDate('appointment_date', $tomorrow)
            ->whereNull('reminder_sent_at')
            ->each(function (Booking $booking) use ($emails, &$sent) {
                if ($emails->sendReminder($booking)) {
                    $sent++;
                }
            });

        $this->info("Sent {$sent} reminder(s) for {$tomorrow}.");

        return self::SUCCESS;
    }
}
