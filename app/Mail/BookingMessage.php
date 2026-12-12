<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Base class for every booking email. All of them render the single
 * emails.booking.message template, so wording lives in the subclasses only.
 */
abstract class BookingMessage extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Booking $booking)
    {
    }

    /** The details table shared by customer emails. */
    protected function jobDetails(): array
    {
        return array_filter([
            'Booking number' => $this->booking->booking_number,
            'Service' => $this->booking->type_label,
            'Date' => $this->booking->formatted_date,
            'Arrival window' => $this->booking->formatted_time,
            'Address' => $this->booking->full_address,
            'Job description' => $this->booking->job_description,
        ]);
    }

    protected function render_(string $subject, string $heading, array|string $intro, array $details = [], ?string $actionUrl = null, ?string $actionLabel = null, ?string $footerNote = null): static
    {
        return $this->subject($subject)
            ->view('emails.booking.message')
            ->with(compact('heading', 'intro', 'details', 'actionUrl', 'actionLabel', 'footerNote'));
    }

    protected function manageUrl(): string
    {
        return route('booking.confirm', $this->booking);
    }
}
