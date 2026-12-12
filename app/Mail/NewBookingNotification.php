<?php

namespace App\Mail;

class NewBookingNotification extends BookingMessage
{
    public function build()
    {
        $b = $this->booking;
        $urgent = $b->appointment_date->isToday() || $b->appointment_date->isTomorrow();

        return $this->render_(
            ($urgent ? 'SOON: ' : '') . "New booking: {$b->full_name} - {$b->type_label}",
            'New booking request',
            $urgent ? 'This job is today or tomorrow.' : 'A customer submitted a booking request.',
            $this->jobDetails() + array_filter([
                'Customer' => $b->full_name,
                'Phone' => $b->phone,
                'Email' => $b->email,
                'Photos attached' => $b->photos ? count($b->photos) . ' (open the booking to view)' : null,
            ]),
            route('admin.bookings.show', $b),
            'Open in admin',
        );
    }
}
