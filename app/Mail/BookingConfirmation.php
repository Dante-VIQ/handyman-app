<?php

namespace App\Mail;

use App\Models\Booking;

/** Customer email: "we received your request" or, once approved, "confirmed". */
class BookingConfirmation extends BookingMessage
{
    public function __construct(Booking $booking, public bool $confirmed = false)
    {
        parent::__construct($booking);
    }

    public function build()
    {
        $name = config('business.short_name');

        if ($this->confirmed) {
            return $this->render_(
                "Your {$name} booking is confirmed",
                'Your booking is confirmed',
                "Hi {$this->booking->first_name}, we have you on the schedule. Please make sure someone is home during the arrival window.",
                $this->jobDetails(),
                $this->manageUrl(),
                'View or cancel booking',
            );
        }

        return $this->render_(
            "We received your {$name} booking request",
            'We received your request',
            [
                "Hi {$this->booking->first_name}, thanks for booking with {$name}.",
                'We will review the details and confirm your arrival window within one business day.',
            ],
            $this->jobDetails(),
            $this->manageUrl(),
            'View or cancel booking',
            'To change the date or time, reply to this email or call us.',
        );
    }
}
