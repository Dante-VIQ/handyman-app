<?php

namespace App\Mail;

use App\Models\Booking;

class BookingCancellation extends BookingMessage
{
    public function __construct(Booking $booking, public ?string $reason = null, public bool $isAdmin = false)
    {
        parent::__construct($booking);
    }

    public function build()
    {
        $b = $this->booking;
        $details = $this->jobDetails() + ['Reason' => $this->reason ?: 'Not given'];

        if ($this->isAdmin) {
            return $this->render_(
                "Booking cancelled: {$b->booking_number} - {$b->full_name}",
                'A customer cancelled a booking',
                "{$b->full_name} ({$b->phone}) cancelled this booking.",
                $details,
            );
        }

        return $this->render_(
            config('business.short_name') . ' booking cancelled',
            'Your booking is cancelled',
            "Hi {$b->first_name}, your booking has been cancelled.",
            $details,
            route('booking.index'),
            'Book another time',
        );
    }
}
