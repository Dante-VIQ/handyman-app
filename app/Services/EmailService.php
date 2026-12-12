<?php

namespace App\Services;

use App\Models\Booking;
use App\Mail\BookingReschedule;
use App\Mail\BookingCancellation;
use App\Mail\BookingConfirmation;
use Illuminate\Support\Facades\Log;
use App\Mail\NewBookingNotification;
use Illuminate\Support\Facades\Mail;

class EmailService
{
    private ?string $adminEmail;
    private ?string $infoEmail;

    public function __construct()
    {
        $this->adminEmail = config('booking.email.admin');
        $this->infoEmail = config('booking.email.info');
    }

    /**
     * Send booking confirmation to customer
     */
    public function sendBookingConfirmation(Booking $booking): bool
    {
        try {
            Mail::to($booking->email)
                ->cc(array_filter([$this->infoEmail]))
                ->send(new BookingConfirmation($booking));

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send booking confirmation', ['exception_class' => get_class($e), 'error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Tell the customer the booking was approved by staff
     */
    public function sendConfirmedNotification(Booking $booking): bool
    {
        try {
            Mail::to($booking->email)
                ->send(new BookingConfirmation($booking, confirmed: true));

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send confirmed notification', ['booking_id' => $booking->id, 'exception_class' => get_class($e), 'error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Send notification to admin team
     */
    public function sendAdminNotification(Booking $booking): bool
    {
        try {
            Mail::to(array_filter([$this->adminEmail]))
                ->send(new NewBookingNotification($booking));

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send admin notification', ['exception_class' => get_class($e), 'error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Send cancellation notification
     */
    public function sendCancellationNotification(Booking $booking, ?string $reason = null): bool
    {
        try {
            // Send to customer
            Mail::to($booking->email)
                ->send(new BookingCancellation($booking, $reason));

            // Send to admin
            Mail::to(array_filter([$this->adminEmail]))
                ->send(new BookingCancellation($booking, $reason, true));

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send cancellation notification', ['exception_class' => get_class($e), 'error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Send reschedule notification
     */
    public function sendRescheduleNotification(Booking $booking, $oldDate, $oldTime): bool
    {
        try {
            Mail::to($booking->email)
                ->cc(array_filter([$this->adminEmail]))
                ->send(new BookingReschedule($booking, $oldDate, $oldTime));

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send reschedule notification', ['exception_class' => get_class($e), 'error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Send reminder for upcoming appointments
     */
    public function sendReminder(Booking $booking): bool
    {
        try {
            Mail::to($booking->email)
                ->send(new \App\Mail\BookingReminder($booking));

            $booking->update(['reminder_sent_at' => now()]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send reminder', ['exception_class' => get_class($e), 'error' => $e->getMessage()]);
            return false;
        }
    }
}
