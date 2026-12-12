<?php

namespace App\Mail;

use App\Models\Booking;
use Carbon\Carbon;

class BookingReschedule extends BookingMessage
{
    public function __construct(Booking $booking, public Carbon $oldDate, public string $oldTime)
    {
        parent::__construct($booking);
    }

    public function build()
    {
        $b = $this->booking;
        $old = $this->oldDate->format('l, F j, Y') . ' at ' . date('g:i A', strtotime($this->oldTime));

        return $this->render_(
            config('business.short_name') . ' booking rescheduled',
            'Your booking was rescheduled',
            "Hi {$b->first_name}, your booking has a new time.",
            ['Previous time' => $old] + $this->jobDetails(),
            $this->manageUrl(),
            'View booking',
        );
    }
}
