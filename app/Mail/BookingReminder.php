<?php

namespace App\Mail;

class BookingReminder extends BookingMessage
{
    public function build()
    {
        $b = $this->booking;

        return $this->render_(
            'Reminder: ' . config('business.short_name') . ' visit tomorrow',
            'See you tomorrow',
            "Hi {$b->first_name}, this is a reminder of your visit tomorrow. Please make sure someone is home during the arrival window.",
            $this->jobDetails(),
            $this->manageUrl(),
            'View or cancel booking',
        );
    }
}
