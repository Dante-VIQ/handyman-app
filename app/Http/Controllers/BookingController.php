<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Services\EmailService;
use App\Services\BookingService;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Exceptions\SlotUnavailable;
use App\Http\Requests\BookingRequest;
use Illuminate\Support\Facades\Storage;


class BookingController extends Controller
{
    protected $bookingService;
    protected $emailService;
    // protected $calendarServiceInterface;

    public function __construct(
        BookingService $bookingService,
        EmailService $emailService,
        // CalendarServiceInterface $calendarServiceInterface
    ) {
        $this->bookingService = $bookingService;
        $this->emailService = $emailService;
        // $this->calendarServiceInterface = $calendarServiceInterface;
    }

    /**
     * Display the booking form page
     */
    public function showForm()
    {
        $today = $this->bookingService->now()->startOfDay();

        return view('booking', [
            'services' => config('booking.services'),
            'minDate' => $today->toDateString(),
            'maxDate' => $today->copy()->addDays((int) config('booking.limits.max_days_advance'))->toDateString(),
            'maxPhotos' => (int) config('booking.limits.max_photos'),
        ]);
    }

    /**
     * Open arrival windows for one date
     */
    public function checkAvailability(Request $request)
    {
        $request->validate(['date' => 'required|date_format:Y-m-d']);

        $date = $this->bookingService->parseDate($request->date);
        $slots = $this->bookingService->getAvailableTimeSlots($date);

        return response()->json([
            'success' => true,
            'date' => $date->format('Y-m-d'),
            'formatted_date' => $date->format('l, F j, Y'),
            'available_slots' => $slots,
            'is_available' => ! empty($slots),
        ]);
    }

    /**
     * Handle booking form submission
     */
    public function submitBooking(BookingRequest $request)
    {
        $data = $request->validated();
        $date = $this->bookingService->parseDate($data['appointment_date']);
        $storedPhotos = [];

        try {
            $booking = DB::transaction(function () use ($data, $date, $request, &$storedPhotos) {
                // Re-check under a row lock so two visitors cannot take the last window
                if (! $this->bookingService->checkTimeSlotAvailability($date, $data['appointment_time'], lock: true)) {
                    throw new SlotUnavailable();
                }

                $duplicate = Booking::where('email', $data['email'])
                    ->whereDate('appointment_date', $date->toDateString())
                    ->whereIn('status', ['pending', 'confirmed'])
                    ->exists();

                if ($duplicate) {
                    throw new SlotUnavailable('You already have a booking on that date. Please pick another day or call us.', 'appointment_date');
                }

                $booking = Booking::create([
                    'type' => $data['service'],
                    'appointment_date' => $date->toDateString(),
                    'appointment_time' => $data['appointment_time'],
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'address' => $data['address'],
                    'city' => $data['city'],
                    'zip' => $data['zip'],
                    'job_description' => $data['job_description'],
                ]);

                // Photos may show the inside of a home: keep them on the private disk
                foreach ($request->file('photos', []) as $photo) {
                    $storedPhotos[] = $photo->store('booking_photos/' . $booking->booking_number, 'local');
                }

                if ($storedPhotos) {
                    $booking->update(['photos' => $storedPhotos]);
                }

                return $booking;
            });
        } catch (SlotUnavailable $e) {
            return $this->rejectBooking($request, $e->getMessage(), $e->field);
        } catch (\Throwable $e) {
            foreach ($storedPhotos as $path) {
                Storage::disk('local')->delete($path);
            }

            // Do not log the message or request body: SQL errors embed bound values
            // (customer name, email, phone).
            Log::error('Booking submission failed', [
                'exception_class' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return $this->rejectBooking($request, 'Something went wrong while saving your booking. Please try again or call us.', null, 500);
        }

        // Emails must never undo a saved booking
        $this->emailService->sendBookingConfirmation($booking);
        $this->emailService->sendAdminNotification($booking);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'booking_id' => $booking->booking_number,
                'redirect_url' => route('booking.confirm', $booking),
            ]);
        }

        return redirect()->route('booking.confirm', $booking);
    }

    private function rejectBooking(Request $request, string $message, ?string $field, int $status = 422)
    {
        $field ??= 'appointment_time';

        if ($request->expectsJson()) {
            return response()->json(['success' => false, 'message' => $message, 'errors' => [$field => [$message]]], $status);
        }

        return back()->withInput($request->except('photos'))->withErrors([$field => $message]);
    }

    /**
     * Show booking confirmation page
     */
    public function showConfirmation(Booking $booking)
    {
        if ($booking->status === 'cancelled') {
            abort(404);
        }

        return view('booking.confirmation', [
            'booking' => $booking,
            'pageTitle' => 'Booking Confirmation'
        ]);
    }

    /**
     * Cancel a booking
     */
    public function cancelBooking(Request $request, Booking $booking)
    {
        $request->validate([
            'reason' => 'nullable|string|max:500'
        ]);

        if (!$booking->isUpcoming()) {
            if (! $request->expectsJson()) {
                return back()->with('error', 'Only upcoming bookings can be cancelled.');
            }

            return response()->json([
                'success' => false,
                'message' => 'Only upcoming bookings can be cancelled.'
            ], 400);
        }

        try {
            $booking->cancel($request->reason);
        } catch (\Throwable $e) {
            Log::error('Booking cancellation failed', [
                'booking_id' => $booking->id,
                'exception_class' => get_class($e),
            ]);

            if (! $request->expectsJson()) {
                return back()->with('error', 'We could not cancel the booking. Please call us.');
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel booking. Please contact us.'
            ], 500);
        }

        // Emails must never undo a saved cancellation
        $this->emailService->sendCancellationNotification($booking, $request->reason);

        if (! $request->expectsJson()) {
            return redirect()->route('booking.index')
                ->with('status', 'Your booking has been cancelled.');
        }

        return response()->json([
            'success' => true,
            'message' => 'Booking cancelled successfully.',
            'redirect_url' => route('booking.index')
        ]);
    }

    /**
     * Reschedule a booking (JSON endpoint; the customer page does not expose it yet)
     */
    public function rescheduleBooking(Request $request, Booking $booking)
    {
        $request->validate([
            'new_date' => 'required|date_format:Y-m-d',
            'new_time' => 'required|date_format:H:i',
        ]);

        if (!$booking->isUpcoming()) {
            return response()->json([
                'success' => false,
                'message' => 'Only upcoming bookings can be rescheduled.'
            ], 400);
        }

        $newDate = $this->bookingService->parseDate($request->new_date);
        $oldDate = $booking->appointment_date;
        $oldTime = $booking->appointment_time;

        try {
            DB::transaction(function () use ($booking, $newDate, $request) {
                if (! $this->bookingService->checkTimeSlotAvailability($newDate, $request->new_time, lock: true)) {
                    throw new SlotUnavailable('The selected time slot is not available.');
                }

                $booking->update([
                    'appointment_date' => $newDate->toDateString(),
                    'appointment_time' => $request->new_time,
                    'notes' => trim($booking->notes . "\nRescheduled from " . $booking->getOriginal('appointment_date')
                        . ' ' . $booking->getOriginal('appointment_time') . ' to '
                        . $newDate->toDateString() . ' ' . $request->new_time),
                ]);
            });
        } catch (SlotUnavailable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            Log::error('Booking reschedule failed', [
                'booking_id' => $booking->id,
                'exception_class' => get_class($e),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to reschedule booking. Please contact us.'
            ], 500);
        }

        $this->emailService->sendRescheduleNotification($booking, $oldDate, $oldTime);

        return response()->json([
            'success' => true,
            'message' => 'Booking rescheduled successfully.',
            'booking' => [
                'date' => $booking->formatted_date,
                'time' => $booking->formatted_time,
            ],
        ]);
    }
}
